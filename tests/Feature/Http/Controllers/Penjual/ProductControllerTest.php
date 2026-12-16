<?php

namespace Tests\Feature\Http\Controllers\Penjual;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_redirects_to_login(): void
    {
        $response = $this->get(route('penjual.products.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_forbids_pembeli_role_from_managing_products(): void
    {
        $pembeli = User::factory()->create(['role' => User::ROLE_PEMBELI]);

        $response = $this->actingAs($pembeli)->get(route('penjual.products.index'));

        $response->assertForbidden();
    }

    public function test_forbids_deleting_product_owned_by_another_booth(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $otherSeller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $ownerBooth = $this->createBoothFor($owner, 'Booth Pemilik', 'booth-pemilik');
        $this->createBoothFor($otherSeller, 'Booth Lain', 'booth-lain');
        $category = $this->createCategory();

        $product = Product::create([
            'booth_id' => $ownerBooth->id,
            'category_id' => $category->id,
            'name' => 'Nasi Uduk Spesial',
            'slug' => 'nasi-uduk-spesial',
            'description' => 'Nasi uduk gurih dengan lauk lengkap.',
            'price' => 18000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $response = $this->actingAs($otherSeller)->delete(route('penjual.products.destroy', $product));

        $response->assertForbidden();
        $this->assertModelExists($product);
    }

    public function test_stores_product_photo_and_renders_working_image_url_on_index_and_catalog(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $this->createBoothFor($seller, 'Dapur Kampus', 'dapur-kampus');
        $category = $this->createCategory();
        $photo = UploadedFile::fake()->image('sate-ayam.jpg', 600, 400);

        $storeResponse = $this->actingAs($seller)->post(route('penjual.products.store'), [
            'name' => 'Sate Ayam Bumbu Kacang',
            'category_id' => $category->id,
            'price' => 20000,
            'stock' => 15,
            'description' => 'Sepuluh tusuk sate ayam dengan lontong.',
            'is_available' => '1',
            'photo' => $photo,
        ]);

        $storeResponse->assertRedirect(route('penjual.products.index'));

        $product = Product::where('slug', 'sate-ayam-bumbu-kacang')->firstOrFail();
        Storage::disk('public')->assertExists((string) $product->photo);

        $expectedMediaUrl = route('media.show', ['path' => $product->photo]);
        $this->assertSame($expectedMediaUrl, $product->photoUrl());

        $indexResponse = $this->actingAs($seller)->get(route('penjual.products.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee($expectedMediaUrl, false);

        auth()->logout();

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee($expectedMediaUrl, false);

        $mediaResponse = $this->get($expectedMediaUrl);
        $mediaResponse->assertOk();
    }

    public function test_rejects_non_image_upload_with_validation_message(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $this->createBoothFor($seller, 'Dapur Kampus', 'dapur-kampus');
        $category = $this->createCategory();
        $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 120, 'application/pdf');

        $response = $this->actingAs($seller)
            ->from(route('penjual.products.create'))
            ->post(route('penjual.products.store'), [
                'name' => 'Mie Goreng Kampus',
                'category_id' => $category->id,
                'price' => 15000,
                'stock' => 10,
                'description' => 'Mie goreng telur ayam kampung.',
                'is_available' => '1',
                'photo' => $invalidFile,
            ]);

        $response->assertRedirect(route('penjual.products.create'));
        $response->assertSessionHasErrors([
            'photo' => 'File yang diunggah harus berupa gambar.',
        ]);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_permanently_deletes_product_and_photo_when_no_order_history_exists(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $booth = $this->createBoothFor($seller, 'Dapur Kampus', 'dapur-kampus');
        $category = $this->createCategory();
        $photoPath = UploadedFile::fake()->image('menu-baru.jpg')->store('products', 'public');

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Menu Percobaan',
            'slug' => 'menu-percobaan',
            'description' => 'Menu belum pernah dipesan pembeli.',
            'price' => 12000,
            'stock' => 0,
            'photo' => $photoPath,
            'is_available' => false,
        ]);

        $response = $this->actingAs($seller)->delete(route('penjual.products.destroy', $product));

        $response->assertRedirect(route('penjual.products.index'));
        $response->assertSessionHas('success', 'Produk "Menu Percobaan" beserta fotonya berhasil dihapus.');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_soft_deletes_product_after_stock_set_to_zero_while_preserving_buyer_order_history(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $buyer = User::factory()->create(['role' => User::ROLE_PEMBELI]);
        $booth = $this->createBoothFor($seller, 'Booth Bu Sari', 'booth-bu-sari');
        $category = $this->createCategory();
        $photoPath = UploadedFile::fake()->image('ayam-madu.jpg')->store('products', 'public');

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Nasi Ayam Madu',
            'slug' => 'nasi-ayam-madu',
            'description' => 'Nasi ayam bakar madu.',
            'price' => 22000,
            'stock' => 0,
            'photo' => $photoPath,
            'is_available' => false,
        ]);

        $order = Order::create([
            'order_code' => 'INV-20261104-0001',
            'user_id' => $buyer->id,
            'booth_id' => $booth->id,
            'total_price' => 22000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Tunai di Booth',
            'ordered_at' => '2026-11-04 10:00:00',
        ]);

        $orderDetail = OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 22000,
            'subtotal' => 22000,
        ]);

        $deleteResponse = $this->actingAs($seller)->delete(route('penjual.products.destroy', $product));

        $deleteResponse->assertRedirect(route('penjual.products.index'));
        $deleteResponse->assertSessionHas(
            'success',
            'Produk "Nasi Ayam Madu" berhasil dihapus dari daftar menu warung. Data riwayat pesanan pembeli tetap tersimpan dengan aman.'
        );
        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->assertModelExists($orderDetail);
        Storage::disk('public')->assertMissing($photoPath);

        $sellerIndex = $this->actingAs($seller)->get(route('penjual.products.index'));
        $sellerIndex->assertOk();
        $sellerIndex->assertSee('Belum Ada Produk');
        $sellerIndex->assertDontSee(route('penjual.products.edit', $product), false);

        $this->get(route('products.show', 'nasi-ayam-madu'))->assertNotFound();

        $buyerOrderPage = $this->actingAs($buyer)->get(route('pembeli.orders.show', $order));
        $buyerOrderPage->assertOk();
        $buyerOrderPage->assertSee('Nasi Ayam Madu');
        $buyerOrderPage->assertSee('Menu Diarsipkan');

        $ratingResponse = $this->actingAs($buyer)->post(
            route('pembeli.ratings.store', ['order' => $order->id, 'product' => $product->id]),
            ['stars' => 5, 'comment' => 'Tetap enak dan porsinya pas.']
        );
        $ratingResponse->assertRedirect(route('pembeli.orders.show', $order));
        $this->assertDatabaseHas('ratings', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'user_id' => $buyer->id,
            'stars' => 5,
        ]);
    }

    public function test_creates_new_product_with_incremented_slug_when_same_named_product_was_soft_deleted(): void
    {
        $seller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $buyer = User::factory()->create(['role' => User::ROLE_PEMBELI]);
        $booth = $this->createBoothFor($seller, 'Kedai Kopi', 'kedai-kopi');
        $category = $this->createCategory();

        $oldProduct = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Es Kopi Aren',
            'slug' => 'es-kopi-aren',
            'description' => 'Resep lama.',
            'price' => 15000,
            'stock' => 0,
            'is_available' => false,
        ]);

        $order = Order::create([
            'order_code' => 'INV-20261104-0002',
            'user_id' => $buyer->id,
            'booth_id' => $booth->id,
            'total_price' => 15000,
            'status' => Order::STATUS_PESANAN,
            'payment_method' => 'Tunai di Booth',
            'ordered_at' => '2026-11-04 11:00:00',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $oldProduct->id,
            'quantity' => 1,
            'unit_price' => 15000,
            'subtotal' => 15000,
        ]);

        $this->actingAs($seller)->delete(route('penjual.products.destroy', $oldProduct));

        $createResponse = $this->actingAs($seller)->post(route('penjual.products.store'), [
            'name' => 'Es Kopi Aren',
            'category_id' => $category->id,
            'price' => 16000,
            'stock' => 20,
            'description' => 'Resep baru lebih creamy.',
            'is_available' => '1',
        ]);

        $createResponse->assertRedirect(route('penjual.products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Es Kopi Aren',
            'slug' => 'es-kopi-aren-1',
            'deleted_at' => null,
        ]);
    }

    public function test_renders_photo_preview_forms_and_admin_booth_report_with_archived_sales(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $seller = User::factory()->create(['role' => User::ROLE_PENJUAL]);
        $buyer = User::factory()->create(['role' => User::ROLE_PEMBELI]);
        $booth = $this->createBoothFor($seller, 'Dapur Nusantara', 'dapur-nusantara');
        $category = $this->createCategory();
        $photoPath = UploadedFile::fake()->image('soto.jpg')->store('products', 'public');

        $activeProduct = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Soto Ayam Kampus',
            'slug' => 'soto-ayam-kampus',
            'description' => 'Soto ayam kuah bening.',
            'price' => 18000,
            'stock' => 12,
            'photo' => $photoPath,
            'is_available' => true,
        ]);

        $archivedProduct = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Lontong Sayur Lama',
            'slug' => 'lontong-sayur-lama',
            'description' => 'Menu lama yang pernah terjual.',
            'price' => 15000,
            'stock' => 0,
            'is_available' => false,
        ]);

        $order = Order::create([
            'order_code' => 'INV-20261104-0009',
            'user_id' => $buyer->id,
            'booth_id' => $booth->id,
            'total_price' => 30000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Tunai di Booth',
            'ordered_at' => '2026-11-04 12:00:00',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $archivedProduct->id,
            'quantity' => 2,
            'unit_price' => 15000,
            'subtotal' => 30000,
        ]);

        $this->actingAs($seller)->delete(route('penjual.products.destroy', $archivedProduct));

        $createForm = $this->actingAs($seller)->get(route('penjual.products.create'));
        $createForm->assertOk();
        $createForm->assertSee('Pratinjau Foto Produk');

        $editForm = $this->actingAs($seller)->get(route('penjual.products.edit', $activeProduct));
        $editForm->assertOk();
        $editForm->assertSee($activeProduct->photoUrl(), false);

        $boothForm = $this->actingAs($seller)->get(route('penjual.booth.edit'));
        $boothForm->assertOk();
        $boothForm->assertSee('Unggah Foto / Logo Warung');

        $adminReport = $this->actingAs($admin)->get(route('admin.booths.show', $booth));
        $adminReport->assertOk();
        $adminReport->assertSee('Lontong Sayur Lama');
        $adminReport->assertSee('Dihapus');
    }

    private function createBoothFor(User $seller, string $name, string $slug): Booth
    {
        return Booth::create([
            'user_id' => $seller->id,
            'name' => $name,
            'slug' => $slug,
            'description' => 'Booth pengujian.',
            'location' => 'Blok A-01',
            'phone' => '081200001111',
            'payment_info' => 'Tunai di Booth',
            'is_open' => true,
        ]);
    }

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
            'description' => 'Hidangan utama.',
        ]);
    }
}
