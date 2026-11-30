<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_unique_sku_format_without_three_random_digits()
    {
        $sku = Product::generateUniqueSku('Kaos Polos', 'Hitam', 'M');
        $this->assertEquals('WK-KAO-HIT-M', $sku);
    }

    public function test_generate_unique_sku_handles_duplicates_with_counter()
    {
        Product::create([
            'sku' => 'WK-KAO-HIT-M',
            'name' => 'Kaos Polos',
            'color' => 'Hitam',
            'size' => 'M',
            'price' => 50000,
            'stock' => 10,
            'min_stock' => 5,
        ]);

        $sku2 = Product::generateUniqueSku('Kaos Polos', 'Hitam', 'M');
        $this->assertEquals('WK-KAO-HIT-M-2', $sku2);
    }
}
