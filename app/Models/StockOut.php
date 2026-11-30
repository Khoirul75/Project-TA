<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'unit_price',
        'unit_cost',
        'total_price',
        'date',
        'notes',
    ];

    protected static function booted()
    {
        static::creating(function ($stockOut) {
            $product = Product::find($stockOut->product_id);
            if ($product) {
                if (empty($stockOut->unit_price) || $stockOut->unit_price == 0) {
                    $stockOut->unit_price = $product->price ?? 0;
                }
                if (empty($stockOut->unit_cost) || $stockOut->unit_cost == 0) {
                    $stockOut->unit_cost = $product->cost_price ?? 0;
                }
            }
            if (empty($stockOut->type)) {
                $stockOut->type = 'sale';
            }
            $stockOut->total_price = $stockOut->unit_price * $stockOut->quantity;
        });

        static::created(function ($stockOut) {
            $stockOut->product()->decrement('stock', $stockOut->quantity);
        });

        static::updating(function ($stockOut) {
            $originalProductId = $stockOut->getOriginal('product_id');
            $product = Product::find($stockOut->product_id);
            if ($product) {
                if (empty($stockOut->unit_price) || $stockOut->unit_price == 0) {
                    $stockOut->unit_price = $product->price ?? 0;
                }
                if (empty($stockOut->unit_cost) || $stockOut->unit_cost == 0) {
                    $stockOut->unit_cost = $product->cost_price ?? 0;
                }
            }
            $stockOut->total_price = $stockOut->unit_price * $stockOut->quantity;

            $originalQuantity = $stockOut->getOriginal('quantity');

            if ($originalProductId != $stockOut->product_id) {
                Product::where('id', $originalProductId)->increment('stock', $originalQuantity);
                Product::where('id', $stockOut->product_id)->decrement('stock', $stockOut->quantity);
            } else {
                $diff = $stockOut->quantity - $originalQuantity;
                if ($diff > 0) {
                    $stockOut->product()->decrement('stock', $diff);
                } elseif ($diff < 0) {
                    $stockOut->product()->increment('stock', abs($diff));
                }
            }
        });

        static::deleted(function ($stockOut) {
            if ($stockOut->product) {
                $stockOut->product->increment('stock', $stockOut->quantity);
            }
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
