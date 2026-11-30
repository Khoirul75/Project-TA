<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $productId = $request->input('product_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $stockIns = StockIn::with('product')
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

        return view('stock_ins.index', compact('stockIns', 'search', 'productId', 'startDate', 'endDate', 'products'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->orderBy('color')->orderBy('size')->get();
        return view('stock_ins.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        StockIn::create($validated);

        return redirect()->route('stock_ins.index')->with('success', 'Stok masuk berhasil dicatat!');
    }

    public function update(Request $request, StockIn $stockIn)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $originalProductId = $stockIn->getOriginal('product_id');
        $originalQuantity = $stockIn->getOriginal('quantity');

        if ($originalProductId == $validated['product_id']) {
            $diff = $validated['quantity'] - $originalQuantity;
            if ($diff < 0 && ($product->stock + $diff) < 0) {
                return back()->withInput()->withErrors([
                    'quantity' => "Pengurangan stok masuk tidak dapat dilakukan karena sisa stok ({$product->stock} pcs) kurang dari jumlah pengurangan!"
                ])->with('open_modal', 'edit_' . $stockIn->id);
            }
        } else {
            $originalProduct = Product::find($originalProductId);
            if ($originalProduct && ($originalProduct->stock - $originalQuantity) < 0) {
                return back()->withInput()->withErrors([
                    'product_id' => "Tidak dapat mengganti produk karena stok tersisa untuk {$originalProduct->name} ({$originalProduct->stock} pcs) kurang dari jumlah yang sudah terpakai!"
                ])->with('open_modal', 'edit_' . $stockIn->id);
            }
        }

        $stockIn->update($validated);

        return redirect()->route('stock_ins.index')->with('success', 'Catatan stok masuk berhasil diperbarui!');
    }

    public function destroy(StockIn $stockIn)
    {
        if ($stockIn->product && ($stockIn->product->stock - $stockIn->quantity) < 0) {
            return back()->with('error', "Tidak dapat menghapus catatan stok masuk karena stok tersisa ({$stockIn->product->stock} pcs) kurang dari jumlah stok masuk yang sudah digunakan untuk transaksi keluar!");
        }

        $stockIn->delete();
        return redirect()->route('stock_ins.index')->with('success', 'Catatan stok masuk berhasil dihapus!');
    }
}
