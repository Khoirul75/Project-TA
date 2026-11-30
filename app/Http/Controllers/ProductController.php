<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $size = $request->input('size');
        $stockStatus = $request->input('stock_status');

        $products = Product::query()
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('color', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($size, function ($query, $size) {
                return $query->where('size', $size);
            })
            ->when($stockStatus, function ($query, $stockStatus) {
                if ($stockStatus === 'low') {
                    return $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
                } elseif ($stockStatus === 'empty') {
                    return $query->where('stock', '<=', 0);
                } elseif ($stockStatus === 'normal') {
                    return $query->whereColumn('stock', '>', 'min_stock');
                }
            })
            ->latest()
            ->get();

        $categories = Product::whereNotNull('category')->where('category', '!=', '')->distinct()->pluck('category');

        return view('products.index', compact('products', 'search', 'category', 'size', 'stockStatus', 'categories'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        if ($request->has('price')) {
            $request->merge(['price' => str_replace('.', '', $request->input('price'))]);
        }
        if ($request->has('cost_price')) {
            $request->merge(['cost_price' => str_replace('.', '', $request->input('cost_price'))]);
        }

        $validated = $request->validate([
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'size' => 'required|string|max:20',
            'color' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('products', 'public');
            $validated['photo'] = $path;
        }

        // SKU auto generation if left empty is handled in Product Model booted static hook,
        // but if provided explicitly, we keep it.
        if (empty($validated['sku'])) {
            unset($validated['sku']);
        }

        $initialStock = (int) $validated['stock'];
        $validated['stock'] = 0;

        $product = Product::create($validated);

        if ($initialStock > 0) {
            StockIn::create([
                'product_id' => $product->id,
                'quantity' => $initialStock,
                'date' => now()->toDateString(),
                'notes' => 'Stok awal produk baru',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($request->has('price')) {
            $request->merge(['price' => str_replace('.', '', $request->input('price'))]);
        }
        if ($request->has('cost_price')) {
            $request->merge(['cost_price' => str_replace('.', '', $request->input('cost_price'))]);
        }

        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'size' => 'required|string|max:20',
            'color' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->boolean('remove_photo')) {
            if ($product->photo && Storage::disk('public')->exists($product->photo)) {
                Storage::disk('public')->delete($product->photo);
            }
            $validated['photo'] = null;
        } elseif ($request->hasFile('photo')) {
            if ($product->photo && Storage::disk('public')->exists($product->photo)) {
                Storage::disk('public')->delete($product->photo);
            }
            $validated['photo'] = $request->file('photo')->store('products', 'public');
        }

        $oldStock = (int) $product->stock;
        $newStock = (int) $validated['stock'];
        $diff = $newStock - $oldStock;

        // Update product fields while keeping old stock for StockIn/StockOut model events
        $validated['stock'] = $oldStock;
        $product->update($validated);

        if ($diff > 0) {
            StockIn::create([
                'product_id' => $product->id,
                'quantity' => $diff,
                'date' => now()->toDateString(),
                'notes' => 'Penyesuaian stok produk (penambahan)',
            ]);
        } elseif ($diff < 0) {
            StockOut::create([
                'product_id' => $product->id,
                'type' => 'adjustment',
                'quantity' => abs($diff),
                'date' => now()->toDateString(),
                'notes' => 'Penyesuaian stok produk (pengurangan)',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->photo && Storage::disk('public')->exists($product->photo)) {
            Storage::disk('public')->delete($product->photo);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
