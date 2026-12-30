<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HomeSearchAndCategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_dedicated_category_search_page_work_with_interactive_filters(): void
    {
        $catBerat = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
        ]);
        $catRingan = Category::create([
            'name' => 'Makanan Ringan',
            'slug' => 'makanan-ringan',
        ]);
        $catMinuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
        ]);

        $penjual = User::create([
            'name' => 'Penjual Kantin',
            'email' => 'kantin@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Kantin Blok A',
            'slug' => 'kantin-blok-a',
            'location' => 'Blok A-01',
            'is_open' => true,
        ]);

        Product::create([
            'booth_id' => $booth->id,
            'category_id' => $catBerat->id,
            'name' => 'Nasi Ayam Geprek Komplit',
            'slug' => 'nasi-ayam-geprek-komplit',
            'description' => 'Ayam geprek pedas',
            'price' => 22000,
            'stock' => 20,
            'is_available' => true,
        ]);

        Product::create([
            'booth_id' => $booth->id,
            'category_id' => $catRingan->id,
            'name' => 'Risoles Mayo Kantin',
            'slug' => 'risoles-mayo-kantin',
            'description' => 'Camilan risoles isi mayo',
            'price' => 10000,
            'stock' => 30,
            'is_available' => true,
        ]);

        Product::create([
            'booth_id' => $booth->id,
            'category_id' => $catMinuman->id,
            'name' => 'Es Kopi Susu Gula Aren',
            'slug' => 'es-kopi-susu-gula-aren',
            'description' => 'Minuman kopi dingin',
            'price' => 28000,
            'stock' => 15,
            'is_available' => true,
        ]);

        // 1. Beranda menampilkan hero full-width di luar <main>, kartu kategori terpisah, rak katalog terpisah, dan kontrol interaktif
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk()
            ->assertSee('Makanan Berat')
            ->assertSee('Makanan Ringan')
            ->assertSee('Minuman')
            ->assertSee('Semua Menu')
            ->assertSee(route('categories.show', 'makanan-berat'))
            ->assertSee(route('products.search'))
            ->assertSee('data-shelf-tab="all"', false)
            ->assertSee('data-shelf-tab="makanan-berat"', false)
            ->assertSee('data-shelf-tab="makanan-ringan"', false)
            ->assertSee('data-shelf-tab="minuman"', false)
            ->assertSee('data-category-shelf="makanan-berat"', false)
            ->assertSee('data-category-shelf="makanan-ringan"', false)
            ->assertSee('data-category-shelf="minuman"', false)
            ->assertSee('id="quickViewProductModal"', false)
            ->assertSee('kantin-media-preview-trigger', false)
            ->assertDontSee('quick-view-btn', false)
            ->assertSee('Lihat Pratinjau')
            ->assertSee('Nasi Ayam Geprek Komplit')
            ->assertSee('Risoles Mayo Kantin')
            ->assertSee('Es Kopi Susu Gula Aren');

        $homeHtml = $homeResponse->getContent();
        $heroPos = strpos($homeHtml, 'class="kantin-hero-search');
        $mainPos = strpos($homeHtml, '<main class="py-4">');
        $this->assertNotFalse($heroPos);
        $this->assertNotFalse($mainPos);
        $this->assertLessThan($mainPos, $heroPos);

        // 2. Halaman khusus kategori (/kategori/makanan-ringan) hanya menampilkan Makanan Ringan
        $this->get(route('categories.show', 'makanan-ringan'))
            ->assertOk()
            ->assertSee('1 produk ditemukan')
            ->assertSee('Risoles Mayo Kantin')
            ->assertSee('LIHAT')
            ->assertDontSee('Nasi Ayam Geprek Komplit')
            ->assertDontSee('Es Kopi Susu Gula Aren');

        // 3. Halaman /search dengan filter rentang harga min_price & max_price
        $this->get(route('products.search', ['min_price' => 15000, 'max_price' => 25000]))
            ->assertOk()
            ->assertSee('1 produk ditemukan')
            ->assertSee('Nasi Ayam Geprek Komplit')
            ->assertDontSee('Risoles Mayo Kantin')
            ->assertDontSee('Es Kopi Susu Gula Aren');

        // 4. Endpoint AJAX interaktif (/search?partial=1) mengembalikan JSON terstruktur
        $ajaxResponse = $this->getJson(route('products.search', [
            'category' => 'minuman',
            'min_price' => 20000,
            'max_price' => 30000,
            'q' => 'Kopi',
            'sort' => 'price_asc',
            'partial' => 1,
        ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $ajaxResponse->assertOk()
            ->assertJson([
                'total' => 1,
                'category_name' => 'Minuman',
                'category_slug' => 'minuman',
            ]);

        $this->assertStringContainsString('Es Kopi Susu Gula Aren', (string) $ajaxResponse->json('html'));
        $this->assertStringNotContainsString('Risoles Mayo Kantin', (string) $ajaxResponse->json('html'));

        // 5. Penjual tetap dialihkan ke Dashboard Penjual jika mengakses /search atau /kategori/{slug}
        $this->actingAs($penjual)->get(route('products.search'))->assertRedirect(route('penjual.dashboard'));
        $this->actingAs($penjual)->get(route('categories.show', 'makanan-berat'))->assertRedirect(route('penjual.dashboard'));
    }

    public function test_search_card_preserves_lihat_button_layout_for_long_unbroken_product_names(): void
    {
        $category = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
        ]);

        $penjual = User::create([
            'name' => 'Penjual Test',
            'email' => 'penjual-long-name@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Untuk Test',
            'slug' => 'untuk-test',
            'location' => 'Blok B-02',
            'is_open' => true,
        ]);

        $longName = 'Produk Testtttttttttttttttttttttttttttttttttttt';

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => $longName,
            'slug' => 'produk-test-nama-sangat-panjang',
            'description' => 'Produk uji nama sangat panjang tanpa spasi',
            'price' => 10000,
            'stock' => 4,
            'is_available' => true,
        ]);

        $ssrResponse = $this->get(route('categories.show', 'makanan-berat'));
        $ssrResponse->assertOk()
            ->assertSee('.min-w-0 {', false)
            ->assertSee('.kantin-search-card-head {', false)
            ->assertSee('overflow-wrap: anywhere;', false)
            ->assertSee('class="kantin-search-card-head mb-3"', false)
            ->assertSee('class="kantin-search-card-info min-w-0"', false)
            ->assertSee('class="kantin-search-product-title mb-0"', false)
            ->assertSee($longName)
            ->assertSee('class="btn btn-sm btn-coop-amber px-3 flex-shrink-0 text-nowrap" style="min-height: 44px;"', false)
            ->assertSee(route('products.show', $product->slug), false);

        $ajaxResponse = $this->getJson(route('products.search', [
            'category' => 'makanan-berat',
            'q' => 'Testtttt',
            'partial' => 1,
        ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $ajaxResponse->assertOk();
        $partialHtml = (string) $ajaxResponse->json('html');
        $this->assertStringContainsString($longName, $partialHtml);
        $this->assertStringContainsString('kantin-search-card-head', $partialHtml);
        $this->assertStringContainsString('flex-shrink-0 text-nowrap', $partialHtml);

        $this->get(route('products.show', $product->slug))->assertOk()->assertSee($longName);
    }
}
