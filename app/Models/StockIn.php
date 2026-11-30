<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'date',
        'notes',
    ];

    protected static function booted()
    {
        static::creating(function ($stockIn) {
            if (empty($stockIn->unit_cost) || $stockIn->unit_cost == 0) {
                $product = Product::find($stockIn->product_id);
                $stockIn->unit_cost = $product ? $product->cost_price : 0;
            }
            $stockIn->total_cost = $stockIn->unit_cost * $stockIn->quantity;
        });

        static::created(function ($stockIn) {
            $stockIn->product()->increment('stock', $stockIn->quantity);
        });

        static::updating(function ($stockIn) {
            if (empty($stockIn->unit_cost) || $stockIn->unit_cost == 0) {
                $product = Product::find($stockIn->product_id);
                $stockIn->unit_cost = $product ? $product->cost_price : 0;
            }
            $stockIn->total_cost = $stockIn->unit_cost * $stockIn->quantity;

            $originalQuantity = $stockIn->getOriginal('quantity');
            $originalProductId = $stockIn->getOriginal('product_id');

            if ($originalProductId != $stockIn->product_id) {
                Product::where('id', $originalProductId)->decrement('stock', $originalQuantity);
                Product::where('id', $stockIn->product_id)->increment('stock', $stockIn->quantity);
            } else {
                $diff = $stockIn->quantity - $originalQuantity;
                if ($diff > 0) {
                    $stockIn->product()->increment('stock', $diff);
                } elseif ($diff < 0) {
                    $stockIn->product()->decrement('stock', abs($diff));
                }
            }
        });

        static::deleted(function ($stockIn) {
            if ($stockIn->product) {
                $newStock = max(0, $stockIn->product->stock - $stockIn->quantity);
                $stockIn->product->update(['stock' => $newStock]);
            }
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
