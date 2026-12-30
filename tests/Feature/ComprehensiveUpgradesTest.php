<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Booth;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\OfflineSale;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderNotification;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComprehensiveUpgradesTest extends TestCase
{
    use RefreshDatabase;

    public function test_separate_role_profile_tables_and_strict_rbac_work_properly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $regularAdmin = User::where('email', 'admin@koperasi.unsada.ac.id')->firstOrFail();
        $this->assertDatabaseMissing('users', ['email' => 'superadmin@koperasi.unsada.ac.id']);

        $penjual = User::create([
            'name' => 'Penjual Relasi',
            'email' => 'penjual.relasi@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
            'phone' => '081211112222',
            'address' => 'Blok A-03',
        ]);

        $pembeli = User::create([
            'name' => 'Pembeli Relasi',
            'email' => 'pembeli.relasi@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
            'phone' => '081322223333',
            'address' => 'FT UNSADA',
        ]);

        // Pastikan tabel relasi terpisah admins, penjuals, pembelis terisi otomatis & berelasi sesuai role
        $this->assertInstanceOf(Admin::class, $regularAdmin->adminProfile);
        $this->assertNull($regularAdmin->penjualProfile);
        $this->assertNull($regularAdmin->pembeliProfile);

        $this->assertInstanceOf(Penjual::class, $penjual->penjualProfile);
        $this->assertSame('Penjual Relasi', $penjual->penjualProfile->owner_name);
        $this->assertNull($penjual->adminProfile);

        $this->assertInstanceOf(Pembeli::class, $pembeli->pembeliProfile);
        $this->assertSame('Pembeli Relasi', $pembeli->pembeliProfile->full_name);
        $this->assertNull($pembeli->adminProfile);

        // RBAC ketat berlaku untuk setiap role
        $this->actingAs($regularAdmin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($regularAdmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($regularAdmin)->get(route('admin.reports.print'))->assertOk();
        $this->actingAs($regularAdmin)->get(route('penjual.dashboard'))->assertForbidden();
        $this->actingAs($regularAdmin)->get(route('pembeli.cart.index'))->assertForbidden();

        $this->actingAs($pembeli)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pembeli)->get(route('penjual.dashboard'))->assertForbidden();
        $this->actingAs($penjual)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($penjual)->get(route('pembeli.cart.index'))->assertForbidden();
    }

    public function test_seller_delivery_fee_cart_checkout_and_interactive_order_notifications(): void
    {
        Storage::fake('public');

        $category = Category::create(['name' => 'Makanan Berat', 'slug' => 'makanan-berat']);

        $penjual = User::create([
            'name' => 'Bu Sari',
            'email' => 'sari@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
            'phone' => '081255556666',
        ]);

        $pembeli = User::create([
            'name' => 'Andi Pembeli',
            'email' => 'andi@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
            'phone' => '081377778888',
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Warung Bu Sari',
            'slug' => 'warung-bu-sari',
            'description' => 'Masakan rumahan',
            'location' => 'Blok B-01',
            'phone' => '081255556666',
            'payment_info' => 'Transfer atau QRIS',
            'delivery_fee' => 1500,
            'is_open' => true,
        ]);

        // 1. Penjual mengatur sendiri tarif delivery warung menjadi Rp 3.500
        $this->actingAs($penjual)
            ->put(route('penjual.booth.update'), [
                'name' => 'Warung Bu Sari',
                'location' => 'Blok B-01',
                'phone' => '081255556666',
                'bank_account' => 'BCA 1234567890 a.n. Sari',
                'payment_info' => 'Transfer BCA atau QRIS',
                'delivery_fee' => 3500,
                'description' => 'Masakan rumahan segar.',
                'is_open' => '1',
            ])
            ->assertRedirect(route('penjual.booth.edit'));

        $this->assertEquals(3500.0, $booth->fresh()->deliveryFeeAmount());

        $productA = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Nasi Rendang',
            'slug' => 'nasi-rendang',
            'description' => 'Rendang sapi empuk',
            'price' => 20000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $productB = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Telur Balado',
            'slug' => 'telur-balado',
            'description' => 'Telur balado pedas',
            'price' => 8000,
            'stock' => 10,
            'is_available' => true,
        ]);

        // 2. Pembeli memilah produk terlebih dahulu ke Keranjang Belanja
        $this->actingAs($pembeli)
            ->post(route('pembeli.cart.add'), [
                'product_id' => $productA->id,
                'quantity' => 2,
                'redirect_to' => 'cart',
            ])
            ->assertRedirect(route('pembeli.cart.index'));

        $this->actingAs($pembeli)
            ->post(route('pembeli.cart.add'), [
                'product_id' => $productB->id,
                'quantity' => 1,
            ]);

        $cartItemA = CartItem::where('user_id', $pembeli->id)->where('product_id', $productA->id)->firstOrFail();
        $cartItemB = CartItem::where('user_id', $pembeli->id)->where('product_id', $productB->id)->firstOrFail();

        // Ubah jumlah produk A di keranjang menjadi 3 porsi
        $this->actingAs($pembeli)
            ->patch(route('pembeli.cart.update', $cartItemA), ['quantity' => 3])
            ->assertRedirect(route('pembeli.cart.index'));

        $this->assertSame(3, $cartItemA->fresh()->quantity);

        // 3. Pembeli hanya mencentang produk A dari keranjang untuk checkout dengan Delivery (+Rp 3.500)
        $this->actingAs($pembeli)
            ->post(route('pembeli.cart.checkout'), [
                'booth_id' => $booth->id,
                'cart_item_ids' => [$cartItemA->id],
                'payment_method' => Order::PAYMENT_DELIVERY,
                'notes' => 'Antar ke Ruang 301 FT',
            ])
            ->assertRedirect(route('pembeli.orders.preview.show'));

        $this->actingAs($pembeli)
            ->get(route('pembeli.orders.preview.show'))
            ->assertOk()
            ->assertSee('Nasi Rendang')
            ->assertDontSee('Telur Balado')
            ->assertSee('Rp 3.500')
            ->assertSee('Rp 63.500');

        // 4. Pembeli mengunggah bukti transfer & mengonfirmasi pesanan
        $proof = UploadedFile::fake()->image('bukti-bayar.png', 400, 600);

        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$productA->id => 3],
                'payment_method' => Order::PAYMENT_DELIVERY,
                'payment_proof' => $proof,
                'notes' => 'Antar ke Ruang 301 FT',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $pembeli->id)->firstOrFail();
        $this->assertEquals(3500.0, (float) $order->delivery_fee);
        $this->assertEquals(63500.0, (float) $order->total_price);
        $this->assertSame(7, $productA->fresh()->stock);
        $this->assertSame(10, $productB->fresh()->stock);

        // Item A terhapus dari keranjang setelah dibeli, item B tetap tersimpan di keranjang
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItemA->id]);
        $this->assertDatabaseHas('cart_items', ['id' => $cartItemB->id]);

        // 5. Notifikasi pesanan baru otomatis terbentuk untuk Penjual dan Pembeli
        $penjualPoll = $this->actingAs($penjual)
            ->getJson(route('notifications.poll', ['context' => 'penjual']));

        $penjualPoll->assertOk()
            ->assertJson([
                'unread_count' => 1,
                'status_counts' => ['pesanan' => 1, 'diproses' => 0, 'siap' => 0],
            ]);

        $this->assertStringContainsString($order->order_code, (string) $penjualPoll->json('notifications.0.title'));

        // 6. Penjual ubah status Pesanan -> Diproses -> Siap => notifikasi proses HANYA masuk ke Pembeli (bukan ke Penjual)
        $this->actingAs($penjual)
            ->patch(route('penjual.orders.update-status', $order), ['status' => Order::STATUS_DIPROSES])
            ->assertRedirect();

        $pembeliPollDiproses = $this->actingAs($pembeli)
            ->getJson(route('notifications.poll', ['context' => 'pembeli']));

        $pembeliPollDiproses->assertOk()
            ->assertJson([
                'unread_count' => 2,
                'status_counts' => ['pesanan' => 0, 'diproses' => 1, 'siap' => 0],
            ]);
        $this->assertSame(Order::STATUS_DIPROSES, $pembeliPollDiproses->json('notifications.0.order_status'));

        // Penjual tidak menerima notifikasi proses 'diproses' maupun 'siap'
        $penjualAfterProcess = $this->actingAs($penjual)
            ->getJson(route('notifications.poll', ['context' => 'penjual']));
        $penjualAfterProcess->assertOk()->assertJson(['unread_count' => 0]);
        $this->assertCount(1, $penjualAfterProcess->json('notifications'));
        $this->assertSame(Order::STATUS_PESANAN, $penjualAfterProcess->json('notifications.0.order_status'));

        $this->actingAs($penjual)
            ->patch(route('penjual.orders.update-status', $order), ['status' => Order::STATUS_SIAP])
            ->assertRedirect();

        $pembeliPollSiap = $this->actingAs($pembeli)
            ->getJson(route('notifications.poll', ['context' => 'pembeli']));

        $pembeliPollSiap->assertOk()
            ->assertJson([
                'unread_count' => 3,
                'status_counts' => ['pesanan' => 0, 'diproses' => 0, 'siap' => 1],
            ]);
        $this->assertSame(Order::STATUS_SIAP, $pembeliPollSiap->json('notifications.0.order_status'));

        // 7. Pembeli memberi rating & ulasan => Penjual langsung menerima notifikasi pemberian rating
        $this->actingAs($pembeli)
            ->post(route('pembeli.ratings.store', ['order' => $order, 'product' => $productA]), [
                'stars' => 5,
                'comment' => 'Rendangnya mantap dan pengiriman cepat!',
            ])
            ->assertRedirect(route('pembeli.orders.show', $order));

        $penjualAfterRating = $this->actingAs($penjual)
            ->getJson(route('notifications.poll', ['context' => 'penjual']));

        $penjualAfterRating->assertOk()->assertJson(['unread_count' => 1]);
        $this->assertCount(2, $penjualAfterRating->json('notifications'));
        $this->assertSame(OrderNotification::TYPE_RATING, $penjualAfterRating->json('notifications.0.order_status'));
        $this->assertStringContainsString('5/5 Bintang', (string) $penjualAfterRating->json('notifications.0.title'));
        $this->assertStringContainsString('Rendangnya mantap', (string) $penjualAfterRating->json('notifications.0.message'));

        // Header lonceng notifikasi Penjual aktif dengan dot merah (1 belum dibaca) & filter Pesanan Masuk + Rating
        $this->actingAs($penjual)
            ->get(route('penjual.dashboard'))
            ->assertOk()
            ->assertSee('data-bell-trigger', false)
            ->assertSee('class="notif-bell-dot "', false)
            ->assertSee('Notifikasi Pesanan Masuk &amp; Rating Pembeli', false)
            ->assertSee('data-notif-filter="rating"', false)
            ->assertDontSee('data-notif-filter="diproses"', false);

        // Header lonceng notifikasi Pembeli aktif di halaman publik (Beranda) maupun dashboard dengan dot merah
        $this->actingAs($pembeli)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('data-bell-trigger', false)
            ->assertSee('class="notif-bell-dot "', false)
            ->assertSee('Notifikasi Proses Pesanan Saya');

        // Penjual tidak boleh menandai notifikasi milik Pembeli (403)
        $pembeliNotif = OrderNotification::where('user_id', $pembeli->id)->latest()->firstOrFail();
        $this->actingAs($penjual)
            ->postJson(route('notifications.read', $pembeliNotif))
            ->assertForbidden();

        // Pembeli menandai semua notifikasi sebagai sudah dibaca => dot merah lonceng otomatis tersembunyi
        $this->actingAs($pembeli)
            ->postJson(route('notifications.read-all'), ['context' => 'pembeli'])
            ->assertOk()
            ->assertJson(['unread_count' => 0]);

        $this->actingAs($pembeli)
            ->get(route('pembeli.dashboard'))
            ->assertOk()
            ->assertSee('class="notif-bell-dot d-none"', false);
    }

    public function test_admin_sales_recapitulation_filters_and_print_report_work(): void
    {
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);

        $admin = User::create([
            'name' => 'Kepala Koperasi Uji',
            'email' => 'admin.rekap@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $penjual1 = User::create([
            'name' => 'Penjual A',
            'email' => 'penjual.a@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);
        $penjual2 = User::create([
            'name' => 'Penjual B',
            'email' => 'penjual.b@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);
        $pembeli = User::create([
            'name' => 'Pembeli Rekap',
            'email' => 'pembeli.rekap@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $booth1 = Booth::create([
            'user_id' => $penjual1->id,
            'name' => 'Warung Kopi A',
            'slug' => 'warung-kopi-a',
            'is_open' => true,
        ]);
        $booth2 = Booth::create([
            'user_id' => $penjual2->id,
            'name' => 'Warung Teh B',
            'slug' => 'warung-teh-b',
            'is_open' => true,
        ]);

        $product1 = Product::create([
            'booth_id' => $booth1->id,
            'category_id' => $category->id,
            'name' => 'Kopi Susu',
            'slug' => 'kopi-susu',
            'description' => 'Kopi susu dingin',
            'price' => 15000,
            'stock' => 20,
            'is_available' => true,
        ]);

        $order1 = Order::create([
            'order_code' => 'INV-20261210-AAA1',
            'user_id' => $pembeli->id,
            'booth_id' => $booth1->id,
            'delivery_fee' => 0,
            'total_price' => 30000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => Order::PAYMENT_TRANSFER,
            'ordered_at' => '2026-12-10 10:00:00',
        ]);
        OrderDetail::create([
            'order_id' => $order1->id,
            'product_id' => $product1->id,
            'quantity' => 2,
            'unit_price' => 15000,
            'subtotal' => 30000,
        ]);

        OfflineSale::create([
            'booth_id' => $booth1->id,
            'product_id' => $product1->id,
            'sale_code' => 'OFF-20261210-001',
            'product_name' => 'Kopi Susu',
            'quantity' => 1,
            'unit_price' => 15000,
            'total_price' => 15000,
            'payment_method' => OfflineSale::PAYMENT_TUNAI,
            'sold_at' => '2026-12-10 11:00:00',
        ]);

        // Filter khusus Warung Kopi A pada tanggal 2026-12-10
        $this->actingAs($admin)
            ->get(route('admin.dashboard', [
                'booth_id' => $booth1->id,
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-10',
                'sales_type' => 'all',
            ]))
            ->assertOk()
            ->assertSee('Warung Kopi A')
            ->assertSee('Rp 45.000')
            ->assertSee('INV-20261210-AAA1');

        // Halaman cetak rekapitulasi terfilter
        $this->actingAs($admin)
            ->get(route('admin.reports.print', [
                'booth_id' => $booth1->id,
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-10',
                'sales_type' => 'all',
            ]))
            ->assertOk()
            ->assertSee('UNIVERSITAS DARMA PERSADA')
            ->assertSee('Warung Kopi A')
            ->assertDontSee('Warung Teh B')
            ->assertSee('INV-20261210-AAA1')
            ->assertSee('OFF-20261210-001')
            ->assertSee('Rp 45.000');

        // Cetak laporan khusus 1 warung
        $this->actingAs($admin)
            ->get(route('admin.booths.print', $booth1))
            ->assertOk()
            ->assertSee('Laporan Rekapitulasi Penjualan Warung: Warung Kopi A');
    }

    public function test_seller_can_toggle_cash_on_site_and_checkout_enforces_payment_options(): void
    {
        Storage::fake('public');

        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);

        $penjual = User::create([
            'name' => 'Pak Budi',
            'email' => 'budi.tunai@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
            'phone' => '081299990001',
        ]);

        $pembeli = User::create([
            'name' => 'Rina Pembeli',
            'email' => 'rina.tunai@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
            'phone' => '081399990002',
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Warung Kopi Pak Budi',
            'slug' => 'warung-kopi-pak-budi',
            'location' => 'Kantin FT',
            'phone' => '081299990001',
            'delivery_fee' => 2000,
            'allow_cash_on_site' => true,
            'is_open' => true,
        ]);

        $product = Product::create([
            'booth_id' => $booth->id,
            'category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'slug' => 'es-teh-manis',
            'description' => 'Segar dingin',
            'price' => 6000,
            'stock' => 15,
            'is_available' => true,
        ]);

        // 1. Penjual menonaktifkan opsi Bayar di Tempat (Tunai di Warung)
        $this->actingAs($penjual)
            ->put(route('penjual.booth.update'), [
                'name' => 'Warung Kopi Pak Budi',
                'location' => 'Kantin FT',
                'phone' => '081299990001',
                'payment_info' => 'Transfer BCA atau QRIS warung',
                'description' => 'Aneka kopi dan minuman dingin segar.',
                'delivery_fee' => 2000,
                'allow_cash_on_site_present' => '1',
                'is_open' => '1',
            ])
            ->assertRedirect(route('penjual.booth.edit'));

        $this->assertFalse($booth->fresh()->allowsCashOnSite());

        // Tambahkan produk ke keranjang
        $this->actingAs($pembeli)
            ->post(route('pembeli.cart.add'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect();

        $cartItem = CartItem::where('user_id', $pembeli->id)->where('product_id', $product->id)->firstOrFail();

        // 2. Halaman keranjang merender kartu metode pembayaran 2 tahap dengan status Nonaktif untuk Bayar Tunai
        $this->actingAs($pembeli)
            ->get(route('pembeli.cart.index'))
            ->assertOk()
            ->assertSee('coop-payment-card', false)
            ->assertSee('QRIS / Transfer')
            ->assertSee('Bayar Tunai')
            ->assertSee('Ambil di Tempat')
            ->assertSee('Delivery / Diantarkan')
            ->assertSee('Nonaktif')
            ->assertSee('Pilihan bayar tunai sedang dinonaktifkan oleh penjual warung ini.');

        // 3. Server menolak checkout dari keranjang, preview langsung, dan simpan pesanan jika memaksa Tunai saat nonaktif
        $this->actingAs($pembeli)
            ->post(route('pembeli.cart.checkout'), [
                'booth_id' => $booth->id,
                'cart_item_ids' => [$cartItem->id],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_PICKUP,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.preview'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 2],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_DIANTARKAN,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 2],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_PICKUP,
            ])
            ->assertRedirect(route('pembeli.cart.index'))
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);

        // 4. Penjual mengaktifkan kembali opsi Bayar Tunai
        $this->actingAs($penjual)
            ->put(route('penjual.booth.update'), [
                'name' => 'Warung Kopi Pak Budi',
                'location' => 'Kantin FT',
                'phone' => '081299990001',
                'payment_info' => 'Transfer BCA atau QRIS warung',
                'description' => 'Aneka kopi dan minuman dingin segar.',
                'delivery_fee' => 2000,
                'allow_cash_on_site_present' => '1',
                'allow_cash_on_site' => '1',
                'is_open' => '1',
            ])
            ->assertRedirect(route('penjual.booth.edit'));

        $this->assertTrue($booth->fresh()->allowsCashOnSite());

        // 5. Bayar Tunai + Ambil di Tempat dapat diselesaikan TANPA mengunggah bukti transfer maupun selfie
        $this->actingAs($pembeli)
            ->post(route('pembeli.cart.checkout'), [
                'booth_id' => $booth->id,
                'cart_item_ids' => [$cartItem->id],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_PICKUP,
            ])
            ->assertRedirect(route('pembeli.orders.preview.show'));

        $this->actingAs($pembeli)
            ->get(route('pembeli.orders.preview.show'))
            ->assertOk()
            ->assertSee('coop-payment-card', false)
            ->assertSee('Bayar Tunai di Warung')
            ->assertSee('Tidak Perlu Unggah Bukti');

        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 2],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_PICKUP,
            ])
            ->assertRedirect();

        $cashOrder = Order::where('user_id', $pembeli->id)->firstOrFail();
        $this->assertSame(Order::PAYMENT_TUNAI, $cashOrder->payment_method);
        $this->assertSame(Order::DELIVERY_PICKUP, $cashOrder->delivery_method);
        $this->assertNull($cashOrder->payment_proof);
        $this->assertEquals(0.0, (float) $cashOrder->delivery_fee);
        $this->assertEquals(12000.0, (float) $cashOrder->total_price);
        $this->assertSame(13, $product->fresh()->stock);

        // Detail pesanan pada sisi Pembeli & Penjual menampilkan keterangan Bayar Tunai (Ambil di Tempat)
        $this->actingAs($pembeli)
            ->get(route('pembeli.orders.show', $cashOrder))
            ->assertOk()
            ->assertSee('Bayar Tunai (Ambil di Tempat)');

        $this->actingAs($penjual)
            ->get(route('penjual.orders.show', $cashOrder))
            ->assertOk()
            ->assertSee('Bayar Tunai (Ambil di Tempat)');

        // 6. Bayar Tunai + Delivery wajib mengunggah Foto Bukti Diri Penerima (Selfie) & mengenakan biaya delivery
        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 1],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_DIANTARKAN,
                'notes' => 'Gedung FT Ruang 204',
            ])
            ->assertSessionHasErrors('payment_proof');

        $selfieFile = UploadedFile::fake()->image('selfie-penerima.jpg', 400, 400);

        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 1],
                'payment_method' => Order::PAYMENT_TUNAI,
                'delivery_method' => Order::DELIVERY_DIANTARKAN,
                'payment_proof' => $selfieFile,
                'notes' => 'Gedung FT Ruang 204',
            ])
            ->assertRedirect();

        $codDeliveryOrder = Order::where('user_id', $pembeli->id)->latest('id')->firstOrFail();
        $this->assertSame(Order::PAYMENT_TUNAI, $codDeliveryOrder->payment_method);
        $this->assertSame(Order::DELIVERY_DIANTARKAN, $codDeliveryOrder->delivery_method);
        $this->assertTrue($codDeliveryOrder->usesIdentityProof());
        $this->assertStringStartsWith('identity-proofs/', (string) $codDeliveryOrder->payment_proof);
        $this->assertEquals(2000.0, (float) $codDeliveryOrder->delivery_fee);
        $this->assertEquals(8000.0, (float) $codDeliveryOrder->total_price);

        // Kedua sisi (Pembeli & Penjual) melihat label Foto Bukti Diri Penerima (Selfie)
        $this->actingAs($pembeli)
            ->get(route('pembeli.orders.show', $codDeliveryOrder))
            ->assertOk()
            ->assertSee('Foto Bukti Diri Penerima (Selfie)')
            ->assertSee('Bayar Tunai + Delivery');

        $this->actingAs($penjual)
            ->get(route('penjual.orders.show', $codDeliveryOrder))
            ->assertOk()
            ->assertSee('Foto Bukti Diri Penerima (Selfie)')
            ->assertSee('Verifikasi Bayar Tunai + Delivery');

        // 7. QRIS / Transfer (baik Ambil di Tempat maupun Delivery) tetap wajib mengunggah bukti pembayaran
        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 1],
                'payment_method' => Order::PAYMENT_TRANSFER,
                'delivery_method' => Order::DELIVERY_PICKUP,
            ])
            ->assertSessionHasErrors('payment_proof');

        $this->actingAs($pembeli)
            ->post(route('pembeli.orders.store'), [
                'booth_id' => $booth->id,
                'items' => [$product->id => 1],
                'payment_method' => Order::PAYMENT_TRANSFER,
                'delivery_method' => Order::DELIVERY_DIANTARKAN,
            ])
            ->assertSessionHasErrors('payment_proof');
    }
}
