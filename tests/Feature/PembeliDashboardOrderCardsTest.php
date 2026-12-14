<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PembeliDashboardOrderCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembeli_dashboard_displays_order_cards_with_ordered_product_images(): void
    {
        $category = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
        ]);

        $penjual = User::create([
            'name' => 'Bu Ne',
            'email' => 'penjual.card@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $pembeli = User::create([
            'name' => 'Wira Pembeli',
            'email' => 'wira.card@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $pembeliLain = User::create([
            'name' => 'Pembeli Lain',
            'email' => 'lain.card@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Kedai Bune',
            'slug' => 'kedai-bune',
            'location' => 'Blok B-02',
            'is_open' => true,
        ]);

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Ayam Bakar Madu',
            'slug' => 'ayam-bakar-madu',
            'description' => 'Ayam bakar madu spesial.',
            'price' => 17000,
            'stock' => 20,
            'photo' => 'products/ayam-bakar-sample.jpg',
            'is_available' => true,
        ]);

        $orderPembeli = Order::create([
            'order_code' => 'INV-20261214-CARD1',
            'user_id' => $pembeli->id,
            'booth_id' => $booth->id,
            'delivery_fee' => 1500,
            'total_price' => 35500,
            'status' => Order::STATUS_SIAP,
            'payment_method' => Order::PAYMENT_TRANSFER,
            'ordered_at' => now(),
        ]);

        OrderDetail::create([
            'order_id' => $orderPembeli->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 17000,
            'subtotal' => 34000,
        ]);

        $orderLain = Order::create([
            'order_code' => 'INV-20261214-OTHER',
            'user_id' => $pembeliLain->id,
            'booth_id' => $booth->id,
            'delivery_fee' => 0,
            'total_price' => 17000,
            'status' => Order::STATUS_PESANAN,
            'payment_method' => Order::PAYMENT_TUNAI,
            'ordered_at' => now(),
        ]);

        OrderDetail::create([
            'order_id' => $orderLain->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 17000,
            'subtotal' => 17000,
        ]);

        $this->actingAs($pembeli)
            ->get(route('pembeli.dashboard'))
            ->assertOk()
            ->assertSee('Halo, Wira Pembeli')
            ->assertSee('id="buyerOrderGrid"', false)
            ->assertDontSee('<table', false)
            ->assertSee('INV-20261214-CARD1')
            ->assertDontSee('INV-20261214-OTHER')
            ->assertSee('Ayam Bakar Madu')
            ->assertSee('Kedai Bune')
            ->assertSee('Delivery')
            ->assertSee('Lihat Detail &amp; Beri Rating', false)
            ->assertSee($product->photoUrl(), false)
            ->assertSee(route('pembeli.orders.show', $orderPembeli));
    }
}
