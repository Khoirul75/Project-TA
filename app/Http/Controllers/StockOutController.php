<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $productId = $request->input('product_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $stockOuts = StockOut::with('product')
            ->when($search, function ($query, $search) {
                return $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('color', 'like', "%{$search}%");
                });
            })
            ->when($productId, function ($query, $productId) {
                return $query->where('product_id', $productId);
            })
            ->when($startDate, function ($query, $startDate) {
                return $query->whereDate('date', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                return $query->whereDate('date', '<=', $endDate);
            })
            ->latest('date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view('stock_outs.index', compact('stockOuts', 'search', 'productId', 'startDate', 'endDate', 'products'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->orderBy('color')->orderBy('size')->get();
        return view('stock_outs.create', compact('products'));
    }

    public function store(Request $request)
    {
        if ($request->has('unit_price') && $request->input('unit_price') !== null) {
            $request->merge(['unit_price' => str_replace('.', '', $request->input('unit_price'))]);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'nullable|string|in:sale,damage,gift,adjustment,other',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock <= 0) {
            return back()->withInput()->withErrors([
                'quantity' => "Stok produk {$product->name} ({$product->sku}) sudah habis (0 pcs)! Tidak dapat mencatat stok keluar."
            ])->with('open_modal', 'create');
        }

        if ($validated['quantity'] > $product->stock) {
            return back()->withInput()->withErrors([
                'quantity' => "Stok tidak mencukupi! Jumlah stok keluar ({$validated['quantity']} pcs) melebihi stok yang tersedia ({$product->stock} pcs) untuk {$product->name} ({$product->sku}). Silakan sesuaikan jumlah stok keluar."
            ])->with('open_modal', 'create');
        }

        StockOut::create($validated);

        return redirect()->route('stock_outs.index')->with('success', 'Stok keluar berhasil dicatat!');
    }

    public function update(Request $request, StockOut $stockOut)
    {
        if ($request->has('unit_price') && $request->input('unit_price') !== null) {
            $request->merge(['unit_price' => str_replace('.', '', $request->input('unit_price'))]);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'nullable|string|in:sale,damage,gift,adjustment,other',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        // Available stock calculation considering current stockOut quantity
        $effectiveStock = ($stockOut->product_id == $product->id)
            ? ($product->stock + $stockOut->quantity)
            : $product->stock;

        if ($effectiveStock <= 0) {
            return back()->withInput()->withErrors([
                'quantity' => "Stok produk {$product->name} ({$product->sku}) sudah habis (0 pcs)! Tidak dapat memperbarui stok keluar."
            ])->with('open_modal', 'edit_' . $stockOut->id);
        }

        if ($validated['quantity'] > $effectiveStock) {
            return back()->withInput()->withErrors([
                'quantity' => "Stok tidak mencukupi! Jumlah stok keluar ({$validated['quantity']} pcs) melebihi stok yang tersedia ({$effectiveStock} pcs) untuk {$product->name} ({$product->sku}). Silakan sesuaikan jumlah stok keluar."
            ])->with('open_modal', 'edit_' . $stockOut->id);
        }

        $stockOut->update($validated);

        return redirect()->route('stock_outs.index')->with('success', 'Catatan stok keluar berhasil diperbarui!');
    }

    public function destroy(StockOut $stockOut)
    {
        $stockOut->delete();
        return redirect()->route('stock_outs.index')->with('success', 'Catatan stok keluar berhasil dihapus!');
    }
}
