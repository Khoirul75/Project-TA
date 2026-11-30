<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'photo',
        'price',
        'cost_price',
        'size',
        'color',
        'stock',
        'min_stock',
        'category',
        'description',
    ];

    /**
     * Auto-generate SKU if not provided or empty
     */
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->sku)) {
                $product->sku = static::generateUniqueSku($product->name, $product->color, $product->size);
            }
        });
    }

    public static function generateUniqueSku($name = 'KAOS', $color = 'MIX', $size = 'M')
    {
        $nameCode = Str::upper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3)) ?: 'KOS';
        $colorCode = Str::upper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $color), 0, 3)) ?: 'CLR';
        $sizeCode = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $size)) ?: 'M';

        $baseSku = "WK-{$nameCode}-{$colorCode}-{$sizeCode}";
        $sku = $baseSku;
        $counter = 1;

        while (static::where('sku', $sku)->exists()) {
            $counter++;
            $sku = "{$baseSku}-{$counter}";
        }

        return $sku;
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class);
    }
}
