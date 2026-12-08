<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\Category;
use App\Models\OfflineSale;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OfflineSaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_can_record_offline_sale_separately_from_online_orders_and_deduct_stock(): void
    {
        $category = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
        ]);

        $penjual = User::create([
            'name' => 'Sari Rahmawati',
            'email' => 'penjual1@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Dapur Bu Sari',
            'slug' => 'dapur-bu-sari',
            'is_open' => true,
        ]);

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Nasi Ayam Bakar',
            'slug' => 'nasi-ayam-bakar',
            'description' => 'Ayam bakar madu',
            'price' => 20000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $response = $this->actingAs($penjual)->post(route('penjual.offline-sales.store'), [
            'product_id' => $product->id,
            'quantity' => 3,
            'payment_method' => OfflineSale::PAYMENT_TUNAI,
            'customer_name' => 'Mahasiswa Walk-in',
            'notes' => 'Beli langsung di booth',
            'deduct_stock' => '1',
        ]);

        $response->assertRedirect(route('penjual.offline-sales.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('offline_sales', 1);
        $this->assertDatabaseCount('orders', 0);

        $sale = OfflineSale::first();
        $this->assertSame($booth->id, $sale->booth_id);
        $this->assertSame($product->id, $sale->product_id);
        $this->assertSame(3, $sale->quantity);
        $this->assertEquals(20000.0, (float) $sale->unit_price);
        $this->assertEquals(60000.0, (float) $sale->total_price);
        $this->assertTrue($sale->deduct_stock);

        $product->refresh();
        $this->assertSame(7, $product->stock);

        // Pastikan halaman pencatatan offline dan dashboard penjual dapat dibuka tanpa error
        $this->actingAs($penjual)
            ->get(route('penjual.offline-sales.index'))
            ->assertOk()
            ->assertSee($sale->sale_code)
            ->assertSee('Nasi Ayam Bakar')
            ->assertSee('Rp 60.000');

        $this->actingAs($penjual)
            ->get(route('penjual.dashboard'))
            ->assertOk()
            ->assertSee('Penjualan Offline (Input Manual)')
            ->assertSee($sale->sale_code);
    }

    public function test_penjual_cannot_record_offline_sale_exceeding_stock_when_deduct_stock_enabled(): void
    {
        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
        ]);

        $penjual = User::create([
            'name' => 'Dimas',
            'email' => 'penjual2@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Kedai Seduh',
            'slug' => 'kedai-seduh',
            'is_open' => true,
        ]);

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Es Kopi Susu',
            'slug' => 'es-kopi-susu',
            'description' => 'Kopi susu gula aren',
            'price' => 15000,
            'stock' => 2,
            'is_available' => true,
        ]);

        $response = $this->actingAs($penjual)->post(route('penjual.offline-sales.store'), [
            'product_id' => $product->id,
            'quantity' => 5,
            'payment_method' => OfflineSale::PAYMENT_QRIS,
            'deduct_stock' => '1',
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('offline_sales', 0);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_penjual_cannot_record_or_delete_other_booth_product_or_offline_sale(): void
    {
        $category = Category::create([
            'name' => 'Kudapan',
            'slug' => 'kudapan',
        ]);

        $penjualA = User::create([
            'name' => 'Penjual A',
            'email' => 'a@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $penjualB = User::create([
            'name' => 'Penjual B',
            'email' => 'b@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $boothA = Booth::create([
            'user_id' => $penjualA->id,
            'name' => 'Booth A',
            'slug' => 'booth-a',
            'is_open' => true,
        ]);

        $boothB = Booth::create([
            'user_id' => $penjualB->id,
            'name' => 'Booth B',
            'slug' => 'booth-b',
            'is_open' => true,
        ]);

        $productA = Product::create([
            'booth_id' => $boothA->id,
            'category_id' => $category->id,
            'name' => 'Risoles A',
            'slug' => 'risoles-a',
            'description' => 'Risoles',
            'price' => 10000,
            'stock' => 10,
            'is_available' => true,
        ]);

        // Penjual B mencoba mencatat produk milik Booth A -> 403
        $this->actingAs($penjualB)->post(route('penjual.offline-sales.store'), [
            'product_id' => $productA->id,
            'quantity' => 1,
            'payment_method' => OfflineSale::PAYMENT_TUNAI,
            'deduct_stock' => '1',
        ])->assertForbidden();

        // Penjual A mencatat lalu Penjual B mencoba menghapus -> 403
        $saleA = OfflineSale::create([
            'sale_code' => 'OFF-20261202-TEST',
            'booth_id' => $boothA->id,
            'product_id' => $productA->id,
            'product_name' => $productA->name,
            'quantity' => 2,
            'unit_price' => 10000,
            'total_price' => 20000,
            'payment_method' => OfflineSale::PAYMENT_TUNAI,
            'deduct_stock' => true,
            'sold_at' => now(),
        ]);
        $productA->decrement('stock', 2);

        $this->actingAs($penjualB)
            ->delete(route('penjual.offline-sales.destroy', $saleA))
            ->assertForbidden();

        // Penjual A menghapus catatannya sendiri -> stok kembali dari 8 ke 10
        $this->actingAs($penjualA)
            ->delete(route('penjual.offline-sales.destroy', $saleA))
            ->assertRedirect(route('penjual.offline-sales.index'));

        $this->assertDatabaseCount('offline_sales', 0);
        $this->assertSame(10, $productA->fresh()->stock);
    }

    public function test_admin_monitoring_displays_online_and_offline_sales_separately(): void
    {
        $category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
        ]);

        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'admin@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $penjual = User::create([
            'name' => 'Penjual Test',
            'email' => 'penjual@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $pembeli = User::create([
            'name' => 'Pembeli Test',
            'email' => 'pembeli@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Booth Uji',
            'slug' => 'booth-uji',
            'is_open' => true,
        ]);

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Soto Ayam',
            'slug' => 'soto-ayam',
            'description' => 'Soto hangat',
            'price' => 15000,
            'stock' => 20,
            'is_available' => true,
        ]);

        Order::create([
            'order_code' => 'INV-20261202-0001',
            'user_id' => $pembeli->id,
            'booth_id' => $booth->id,
            'delivery_fee' => 0,
            'total_price' => 30000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => Order::PAYMENT_TUNAI,
            'ordered_at' => now(),
        ]);

        OfflineSale::create([
            'sale_code' => 'OFF-20261202-9999',
            'booth_id' => $booth->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 3,
            'unit_price' => 15000,
            'total_price' => 45000,
            'payment_method' => OfflineSale::PAYMENT_TUNAI,
            'deduct_stock' => true,
            'sold_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rp 30.000')
            ->assertSee('Rp 45.000');

        $this->actingAs($admin)
            ->get(route('admin.booths.show', $booth))
            ->assertOk()
            ->assertSee('INV-20261202-0001')
            ->assertSee('OFF-20261202-9999');
    }
}
