<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventorySystemTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_product_crud_operations(): void
    {
        // 1. Index
        $response = $this->actingAs($this->user)->get('/products');
        $response->assertStatus(200);

        // 2. Create Page
        $response = $this->actingAs($this->user)->get('/products/create');
        $response->assertStatus(200);

        // 3. Store Product
        $response = $this->actingAs($this->user)->post('/products', [
            'name' => 'Kaos Polo Test',
            'category' => 'Kaos Polo',
            'price' => 75000,
            'cost_price' => 50000,
            'size' => 'L',
            'color' => 'Hitam',
            'stock' => 20,
            'min_stock' => 5,
            'description' => 'Kaos Polo berkualitas tinggi',
        ]);
        $response->assertRedirect('/products');
        
        $product = Product::where('name', 'Kaos Polo Test')->first();
        $this->assertNotNull($product);
        $this->assertEquals('WK-KAO-HIT-L', $product->sku);
        $this->assertEquals(20, $product->stock);

        // 4. Edit Page
        $response = $this->actingAs($this->user)->get("/products/{$product->id}/edit");
        $response->assertStatus(200);

        // 5. Update Product
        $response = $this->actingAs($this->user)->put("/products/{$product->id}", [
            'sku' => $product->sku,
            'name' => 'Kaos Polo Test Updated',
            'category' => 'Kaos Polo',
            'price' => 80000,
            'cost_price' => 55000,
            'size' => 'L',
            'color' => 'Hitam',
            'stock' => 25, // increase stock by 5
            'min_stock' => 5,
        ]);
        $response->assertRedirect('/products');
        $this->assertEquals(25, $product->fresh()->stock);

        // 6. Destroy Product
        $response = $this->actingAs($this->user)->delete("/products/{$product->id}");
        $response->assertRedirect('/products');
        $this->assertNull(Product::find($product->id));
    }

    public function test_stock_in_operations(): void
    {
        $product = Product::create([
            'sku' => 'WK-TSH-BLK-M',
            'name' => 'Kaos Polos',
            'color' => 'Hitam',
            'size' => 'M',
            'price' => 50000,
            'stock' => 10,
            'min_stock' => 5,
        ]);

        // Stock In Index & Create
        $this->actingAs($this->user)->get('/stock_ins')->assertStatus(200);
        $this->actingAs($this->user)->get('/stock_ins/create')->assertStatus(200);

        // Store Stock In
        $response = $this->actingAs($this->user)->post('/stock_ins', [
            'product_id' => $product->id,
            'quantity' => 15,
            'date' => now()->toDateString(),
            'notes' => 'Pasokan Tambahan',
        ]);
        $response->assertRedirect('/stock_ins');
        $this->assertEquals(25, $product->fresh()->stock);

        // Delete Stock In
        $stockIn = StockIn::where('product_id', $product->id)->latest()->first();
        $this->actingAs($this->user)->delete("/stock_ins/{$stockIn->id}")->assertRedirect('/stock_ins');
        $this->assertEquals(10, $product->fresh()->stock);
    }

    public function test_stock_out_operations(): void
    {
        $product = Product::create([
            'sku' => 'WK-TSH-BLK-L',
            'name' => 'Kaos Polos',
            'color' => 'Hitam',
            'size' => 'L',
            'price' => 50000,
            'stock' => 30,
            'min_stock' => 5,
        ]);

        // Stock Out Index & Create
        $this->actingAs($this->user)->get('/stock_outs')->assertStatus(200);
        $this->actingAs($this->user)->get('/stock_outs/create')->assertStatus(200);

        // Store Stock Out
        $response = $this->actingAs($this->user)->post('/stock_outs', [
            'product_id' => $product->id,
            'quantity' => 10,
            'date' => now()->toDateString(),
            'notes' => 'Penjualan',
        ]);
        $response->assertRedirect('/stock_outs');
        $this->assertEquals(20, $product->fresh()->stock);

        // Validate Insufficient Stock
        $responseErr = $this->actingAs($this->user)->post('/stock_outs', [
            'product_id' => $product->id,
            'quantity' => 100,
            'date' => now()->toDateString(),
        ]);
        $responseErr->assertSessionHasErrors(['quantity']);
    }

    public function test_reports_and_admin_management(): void
    {
        // Reports
        $this->actingAs($this->user)->get('/reports')->assertStatus(200);
        $this->actingAs($this->user)->get('/reports/pdf')->assertStatus(200);

        // Admin Management
        $this->actingAs($this->user)->get('/admins')->assertStatus(200);

        // Create Admin
        $response = $this->actingAs($this->user)->post('/admins', [
            'name' => 'Admin Baru',
            'email' => 'newadmin@warungkaos.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertRedirect('/admins');
        $newAdmin = User::where('email', 'newadmin@warungkaos.com')->first();
        $this->assertNotNull($newAdmin);

        // Update name & email of another admin (should succeed without password)
        $responseSuccess = $this->actingAs($this->user)->put("/admins/{$newAdmin->id}", [
            'name' => 'Admin Edit Sukses',
            'email' => 'newadmin_updated@warungkaos.com',
        ]);
        $responseSuccess->assertRedirect('/admins');
        $this->assertEquals('Admin Edit Sukses', $newAdmin->fresh()->name);

        // Attempt to change another admin's password (should be rejected)
        $responsePasswordFail = $this->actingAs($this->user)->put("/admins/{$newAdmin->id}", [
            'name' => 'Admin Edit Sukses',
            'email' => 'newadmin_updated@warungkaos.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $responsePasswordFail->assertSessionHas('error');
    }
}
