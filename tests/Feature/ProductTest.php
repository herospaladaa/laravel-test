<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_page_loads(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertStatus(200);
    }

    public function test_can_create_product(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Test Product',
            'description' => 'Sample description',
            'price' => 19.99,
            'stock' => 10,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'stock' => 10,
        ]);
    }

    public function test_can_update_product(): void
    {
        $product = Product::create([
            'name' => 'Old Name',
            'description' => 'Old desc',
            'price' => 10.00,
            'stock' => 5,
        ]);

        $response = $this->put(route('products.update', $product), [
            'name' => 'Updated Name',
            'description' => 'Updated desc',
            'price' => 25.50,
            'stock' => 15,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Name',
            'stock' => 15,
        ]);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::create([
            'name' => 'To Delete',
            'price' => 5.00,
            'stock' => 1,
        ]);

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
