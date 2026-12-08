<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_test_endpoint_returns_success(): void
    {
        $this->getJson('/api/test')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
            ]);
    }

    public function test_api_products_index_and_show_work_as_expected(): void
    {
        $this->seed([CategorySeeder::class, ProductSeeder::class]);

        $this->getJson('/api/products')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Daftar data produk berhasil diambil',
                'total_data' => 25,
            ])
            ->assertJsonCount(25, 'data');

        $product = Product::firstOrFail();

        $this->getJson('/api/products/'.$product->id_product)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Detail data produk berhasil diambil',
                'data' => [
                    'id_product' => $product->id_product,
                    'name_product' => $product->name_product,
                ],
            ]);

        $this->getJson('/api/products/9999')
            ->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Data produk dengan ID 9999 tidak ditemukan',
                'data' => null,
            ]);
    }

    public function test_api_categories_index_and_show_work_as_expected(): void
    {
        $this->seed(CategorySeeder::class);

        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Daftar kategori produk berhasil diambil',
                'total_data' => 3,
            ])
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/categories/1')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Detail kategori produk berhasil diambil',
                'data' => [
                    'id_category' => 1,
                    'category_name' => 'Makanan US',
                ],
            ]);

        $this->getJson('/api/categories/999')
            ->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Data kategori dengan ID 999 tidak ditemukan',
                'data' => null,
            ]);
    }
}
