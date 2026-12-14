<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileSyncAcrossPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_pembeli_and_admin_profile_changes_sync_immediately_across_all_pages(): void
    {
        $category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
        ]);

        $admin = User::create([
            'name' => 'Admin Lama',
            'email' => 'admin.lama@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
            'phone' => '081100000001',
            'address' => 'Koperasi Lama',
        ]);

        $penjual = User::create([
            'name' => 'Penjual Lama',
            'email' => 'penjual.lama@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
            'phone' => '081200000001',
            'address' => 'Alamat Lama Penjual',
        ]);

        $pembeli = User::create([
            'name' => 'Pembeli Lama',
            'email' => 'pembeli.lama@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
            'phone' => '081300000001',
            'address' => 'Fakultas Lama',
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Warung Sinkron',
            'slug' => 'warung-sinkron',
            'description' => 'Booth uji sinkronisasi',
            'location' => 'Blok A-01',
            'phone' => '081200000001',
            'payment_info' => 'Tunai',
            'is_open' => true,
        ]);

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Sinkron',
            'slug' => 'nasi-goreng-sinkron',
            'description' => 'Menu uji sinkronisasi',
            'price' => 18000,
            'stock' => 15,
            'is_available' => true,
        ]);

        $order = Order::create([
            'order_code' => 'INV-20261209-SYNC',
            'user_id' => $pembeli->id,
            'booth_id' => $booth->id,
            'delivery_fee' => 0,
            'total_price' => 18000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => Order::PAYMENT_TUNAI,
            'ordered_at' => now(),
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 18000,
            'subtotal' => 18000,
        ]);

        Rating::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'user_id' => $pembeli->id,
            'stars' => 5,
            'comment' => 'Enak sekali!',
        ]);

        // 1. Penjual mengubah profil di /penjual/account -> harus sinkron di Profil Booth, Publik, Admin, dan Order Pembeli
        $this->actingAs($penjual)->put(route('penjual.account.email'), [
            'name' => 'Penjual Baru Sinkron',
            'email' => 'penjual.baru@umkm.test',
            'phone' => '081299990001',
            'address' => 'Alamat Baru Penjual',
        ])->assertRedirect(route('penjual.account.edit'));

        $this->actingAs($penjual->fresh())
            ->get(route('penjual.dashboard'))
            ->assertOk()
            ->assertSee('Penjual Baru Sinkron');

        $this->actingAs($penjual->fresh())
            ->get(route('penjual.booth.edit'))
            ->assertOk()
            ->assertSee('081299990001');

        // 2. Pembeli mengubah profil di /pembeli/profile -> harus sinkron di Dashboard Pembeli, Pesanan Penjual, Ulasan Produk, & Admin
        $this->actingAs($pembeli)->put(route('pembeli.profile.update'), [
            'name' => 'Pembeli Baru Sinkron',
            'email' => 'pembeli.baru@mahasiswa.test',
            'phone' => '081399990002',
            'address' => 'Gedung FT Baru UNSADA',
        ])->assertRedirect(route('pembeli.profile.edit'));

        $this->actingAs($pembeli->fresh())
            ->get(route('pembeli.dashboard'))
            ->assertOk()
            ->assertSee('Pembeli Baru Sinkron');

        $this->actingAs($pembeli->fresh())
            ->get(route('pembeli.profile.edit'))
            ->assertOk()
            ->assertSee('Pembeli Baru Sinkron')
            ->assertSee('pembeli.baru@mahasiswa.test')
            ->assertSee('081399990002')
            ->assertSee('Gedung FT Baru UNSADA');

        // Detail pesanan pembeli juga langsung melihat nomor kontak baru penjual/booth
        $this->actingAs($pembeli->fresh())
            ->get(route('pembeli.orders.show', $order))
            ->assertOk()
            ->assertSee('081299990001');

        // Halaman publik Daftar Booth, Detail Booth, & Detail Produk langsung sinkron
        $this->actingAs($pembeli->fresh())
            ->get(route('booths.index'))
            ->assertOk()
            ->assertSee('Penjual Baru Sinkron')
            ->assertSee('081299990001');

        $this->actingAs($pembeli->fresh())
            ->get(route('booths.show', $booth->slug))
            ->assertOk()
            ->assertSee('Penjual Baru Sinkron')
            ->assertSee('081299990001');

        $this->actingAs($pembeli->fresh())
            ->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Pembeli Baru Sinkron');

        // Halaman Pesanan Masuk Penjual langsung melihat nama, telepon, dan alamat baru Pembeli
        $this->actingAs($penjual->fresh())
            ->get(route('penjual.orders.show', $order))
            ->assertOk()
            ->assertSee('Pembeli Baru Sinkron')
            ->assertSee('081399990002')
            ->assertSee('Gedung FT Baru UNSADA');

        // 3. Admin mengubah profil di /admin/profile -> sinkron di Dashboard Admin, Monitoring Outlet, dan Halaman Login
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Kepala Koperasi Baru',
            'email' => 'admin.baru@koperasi.unsada.ac.id',
            'phone' => '081199990003',
            'address' => 'Kantor Koperasi Baru UNSADA',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->actingAs($admin->fresh())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kepala Koperasi Baru')
            ->assertSee('Penjual Baru Sinkron')
            ->assertSee('081299990001')
            ->assertSee('Pembeli Baru Sinkron')
            ->assertSee('081399990002');

        $this->actingAs($admin->fresh())
            ->get(route('admin.booths.show', $booth))
            ->assertOk()
            ->assertSee('Penjual Baru Sinkron')
            ->assertSee('penjual.baru@umkm.test')
            ->assertSee('081299990001')
            ->assertSee('Pembeli Baru Sinkron')
            ->assertSee('081399990002');

        // Logout, pastikan halaman /login tidak menampilkan bocoran akun seeder Admin, lalu login ulang pakai email baru Admin
        $this->actingAs($admin->fresh())->post(route('logout'))->assertRedirect(route('home'));

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Akun Pengelola Koperasi (Database Seeder)')
            ->assertDontSee('admin.baru@koperasi.unsada.ac.id');

        $this->post(route('login.submit'), [
            'email' => 'admin.baru@koperasi.unsada.ac.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Kepala Koperasi Baru')
            ->assertSee('admin.baru@koperasi.unsada.ac.id');
    }
}
