<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenjualProductsCardViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_products_page_displays_product_cards_with_edit_and_delete_actions(): void
    {
        $catRingan = Category::create([
            'name' => 'Makanan Ringan',
            'slug' => 'makanan-ringan',
        ]);
        $catMinuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
        ]);

        $penjualA = User::create([
            'name' => 'Bu Ne',
            'email' => 'bune@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $penjualB = User::create([
            'name' => 'Pak Budi',
            'email' => 'budi@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $boothA = Booth::create([
            'user_id' => $penjualA->id,
            'name' => 'Kedai Bune',
            'slug' => 'kedai-bune',
            'location' => 'Blok B-02',
            'is_open' => true,
        ]);

        $boothB = Booth::create([
            'user_id' => $penjualB->id,
            'name' => 'Warung Budi',
            'slug' => 'warung-budi',
            'location' => 'Blok C-01',
            'is_open' => true,
        ]);

        $productA1 = Product::create([
            'booth_id' => $boothA->id,
            'category_id' => $catRingan->id,
            'name' => 'Risol Ayam',
            'slug' => 'risol-ayam',
            'description' => 'Risol isi ayam gurih dan renyah.',
            'price' => 3000,
            'stock' => 20,
            'is_available' => true,
        ]);

        $productA2 = Product::create([
            'booth_id' => $boothA->id,
            'category_id' => $catMinuman->id,
            'name' => 'Es Teh Manis',
            'slug' => 'es-teh-manis',
            'description' => 'Es teh manis segar.',
            'price' => 5000,
            'stock' => 15,
            'is_available' => true,
        ]);

        $productB = Product::create([
            'booth_id' => $boothB->id,
            'category_id' => $catRingan->id,
            'name' => 'Pastel Rahasia Budi',
            'slug' => 'pastel-rahasia-budi',
            'description' => 'Produk milik booth lain.',
            'price' => 4000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $response = $this->actingAs($penjualA)->get(route('penjual.products.index'));

        $response->assertOk()
            ->assertSee('Daftar Produk: Kedai Bune')
            ->assertSee('id="sellerProductGrid"', false)
            ->assertDontSee('<table', false)
            ->assertSee('Risol Ayam')
            ->assertSee('Es Teh Manis')
            ->assertDontSee('Pastel Rahasia Budi')
            ->assertSee(route('penjual.products.edit', $productA1))
            ->assertSee(route('penjual.products.destroy', $productA1))
            ->assertSee(route('penjual.products.edit', $productA2))
            ->assertSee(route('penjual.products.destroy', $productA2))
            ->assertSee('Edit')
            ->assertSee('Hapus')
            ->assertSee('id="confirmDeleteProductModal"', false);

        // Penjual A tidak boleh menghapus produk milik Penjual B (proteksi server-side 403)
        $this->actingAs($penjualA)
            ->delete(route('penjual.products.destroy', $productB))
            ->assertForbidden();

        // Penjual A dapat menghapus produknya sendiri
        $this->actingAs($penjualA)
            ->delete(route('penjual.products.destroy', $productA1))
            ->assertRedirect(route('penjual.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $productA1->id]);
    }
}
