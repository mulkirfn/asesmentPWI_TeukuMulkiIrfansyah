<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Beranda');
        $this->get('/about')->assertStatus(200)->assertSee('Teuku Mulki Irfan Syah')->assertSee('707082400140');
        $this->get('/contact')->assertStatus(200)->assertSee('Kontak Kami');
    }

    public function test_product_index_displays_seeded_products_with_pagination(): void
    {
        $this->seed([CategorySeeder::class, ProductSeeder::class]);

        $response = $this->get('/product');

        $response->assertStatus(200);
        $response->assertSee('Daftar produk kami');
        $response->assertSee('Halaman : 1');
        $response->assertSee('Jumlah Data : 25');
        $response->assertSee('Data Per Halaman : 10');
    }

    public function test_product_store_validates_input(): void
    {
        $response = $this->post('/product', [
            'name_product' => 'abc',
            'stock_product' => -1,
            'price_product' => -5,
            'desc_product' => '',
        ]);

        $response->assertSessionHasErrors([
            'name_product',
            'stock_product',
            'price_product',
            'desc_product',
        ]);
    }

    public function test_product_crud_flow_create_detail_edit_update_delete(): void
    {
        $this->get('/product/addProduct')->assertStatus(200)->assertSee('Tambah Data Produk');

        // Create
        $this->post('/product', [
            'name_product' => 'Burger Mulki 140',
            'stock_product' => 15,
            'price_product' => 45000,
            'desc_product' => 'BBQ Sauce Spesial',
        ])->assertRedirect('/product')->assertSessionHas('message', 'Data Berhasil Ditambahkan');

        $product = Product::where('name_product', 'Burger Mulki 140')->firstOrFail();

        // Detail
        $this->get('/product/'.$product->id_product)
            ->assertStatus(200)
            ->assertSee('Burger Mulki 140')
            ->assertSee('Rp. 45.000')
            ->assertSee('15 pcs');

        // Edit page
        $this->get('/product/'.$product->id_product.'/edit')
            ->assertStatus(200)
            ->assertSee('Edit Data Produk')
            ->assertSee('Burger Mulki 140');

        // Update
        $this->put('/product/'.$product->id_product, [
            'name_product' => 'Burger Mulki 140',
            'stock_product' => 30,
            'price_product' => 50000,
            'desc_product' => 'Cheese Sauce',
        ])->assertRedirect('/product')->assertSessionHas('message', 'Data Berhasil Diupdate');

        $this->assertDatabaseHas('products', [
            'id_product' => $product->id_product,
            'stock_product' => 30,
            'price_product' => 50000,
            'desc_product' => 'Cheese Sauce',
        ]);

        // Delete
        $this->delete('/product/'.$product->id_product)
            ->assertRedirect('/product')
            ->assertSessionHas('message', 'Data Berhasil Dihapus');

        $this->assertDatabaseMissing('products', [
            'id_product' => $product->id_product,
        ]);
    }

    public function test_category_index_displays_seeded_categories(): void
    {
        $this->seed(CategorySeeder::class);

        $response = $this->get('/category');

        $response->assertStatus(200);
        $response->assertSee('Daftar Kategori');
        $response->assertSee('Makanan US');
        $response->assertSee('Makanan Asia');
        $response->assertSee('Makanan Ringan');
        $response->assertSee('Jumlah Data : 3');
        $response->assertSee('Data Per Halaman : 5');
    }
}
