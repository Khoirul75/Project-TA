<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create Default Admin Users
        User::updateOrCreate(
            ['email' => 'admin@warungkaos.com'],
            [
                'name' => 'Admin Warung Kaos',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'khoirul123@gmail.com'],
            [
                'name' => 'Khoirul Admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Sample Products
        $products = [
            [
                'sku' => 'SKU001',
                'name' => 'Kaos Polos',
                'cost_price' => 40000,
                'price' => 85000,
                'size' => 'L',
                'color' => 'Hitam',
                'stock' => 0,
                'min_stock' => 10,
            ],
            [
                'sku' => 'SKU001-XL',
                'name' => 'Kaos Polos',
                'cost_price' => 40000,
                'price' => 85000,
                'size' => 'XL',
                'color' => 'Hitam',
                'stock' => 0,
                'min_stock' => 10,
            ],
            [
                'sku' => 'SKU002',
                'name' => 'Kaos Polos',
                'cost_price' => 38000,
                'price' => 80000,
                'size' => 'M',
                'color' => 'Putih',
                'stock' => 0,
                'min_stock' => 10,
            ],
            [
                'sku' => 'SKU002-L',
                'name' => 'Kaos Polos',
                'cost_price' => 38000,
                'price' => 80000,
                'size' => 'L',
                'color' => 'Putih',
                'stock' => 0,
                'min_stock' => 5,
            ],
            [
                'sku' => 'SKU003',
                'name' => 'Kaos Polos',
                'cost_price' => 40000,
                'price' => 85000,
                'size' => 'L',
                'color' => 'Navy',
                'stock' => 0,
                'min_stock' => 8,
            ],
            [
                'sku' => 'SKU004',
                'name' => 'Kaos Polos',
                'cost_price' => 42000,
                'price' => 88000,
                'size' => 'XL',
                'color' => 'Abu',
                'stock' => 0,
                'min_stock' => 5,
            ],
            [
                'sku' => 'SKU005',
                'name' => 'Kaos Polos',
                'cost_price' => 40000,
                'price' => 85000,
                'size' => 'M',
                'color' => 'Merah',
                'stock' => 0,
                'min_stock' => 5,
            ],
        ];

        foreach ($products as $pData) {
            $product = Product::updateOrCreate(['sku' => $pData['sku']], $pData);

            // Restock
            StockIn::create([
                'product_id' => $product->id,
                'quantity' => 100,
                'unit_cost' => $product->cost_price,
                'total_cost' => $product->cost_price * 100,
                'date' => Carbon::now()->startOfMonth()->format('Y-m-d'),
                'notes' => 'Pasokan Awal Supplier',
            ]);

            // Sales (Stock Out)
            $qty = rand(20, 60);
            StockOut::create([
                'product_id' => $product->id,
                'type' => 'sale',
                'quantity' => $qty,
                'unit_price' => $product->price,
                'unit_cost' => $product->cost_price,
                'total_price' => $product->price * $qty,
                'date' => Carbon::now()->startOfMonth()->addDays(rand(2, 10))->format('Y-m-d'),
                'notes' => 'Penjualan Toko',
            ]);
        }
    }
}
