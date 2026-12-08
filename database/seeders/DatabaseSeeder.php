<?php

namespace Database\Seeders;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password123');

        // 1. Akun Admin (Kepala Koperasi UMKM)
        User::create([
            'name' => 'Drs. Bambang Suryono (Kepala Koperasi UMKM)',
            'email' => 'admin@koperasi.unsada.ac.id',
            'password' => $defaultPassword,
            'role' => User::ROLE_ADMIN,
            'phone' => '08119001122',
            'address' => 'Gedung Koperasi & IJK Universitas Darma Persada, Jakarta Timur',
        ]);

        // 2. Akun Penjual UMKM
        $penjual1 = User::create([
            'name' => 'Sari Rahmawati',
            'email' => 'penjual1@umkm.test',
            'password' => $defaultPassword,
            'role' => User::ROLE_PENJUAL,
            'phone' => '081288001101',
            'address' => 'Pondok Kelapa, Jakarta Timur',
        ]);

        $penjual2 = User::create([
            'name' => 'Dimas Prasetyo',
            'email' => 'penjual2@umkm.test',
            'password' => $defaultPassword,
            'role' => User::ROLE_PENJUAL,
            'phone' => '081288001102',
            'address' => 'Duren Sawit, Jakarta Timur',
        ]);

        $penjual3 = User::create([
            'name' => 'Hendra Wijaya',
            'email' => 'penjual3@umkm.test',
            'password' => $defaultPassword,
            'role' => User::ROLE_PENJUAL,
            'phone' => '081288001103',
            'address' => 'Klender, Jakarta Timur',
        ]);

        // 3. Akun Pembeli
        $pembeli1 = User::create([
            'name' => 'Wira Buana Dikusuma',
            'email' => 'pembeli1@mahasiswa.test',
            'password' => $defaultPassword,
            'role' => User::ROLE_PEMBELI,
            'phone' => '081399002201',
            'address' => 'Fakultas Teknik, Universitas Darma Persada',
        ]);

        $pembeli2 = User::create([
            'name' => 'Rina Kartika Putri',
            'email' => 'pembeli2@mahasiswa.test',
            'password' => $defaultPassword,
            'role' => User::ROLE_PEMBELI,
            'phone' => '081399002202',
            'address' => 'Fakultas Ekonomi, Universitas Darma Persada',
        ]);

        $pembeli3 = User::create([
            'name' => 'Bagus Setiawan',
            'email' => 'pembeli3@mahasiswa.test',
            'password' => $defaultPassword,
            'role' => User::ROLE_PEMBELI,
            'phone' => '081399002203',
            'address' => 'Fakultas Bahasa dan Budaya, Universitas Darma Persada',
        ]);

        // 4. Kategori Produk
        $catMakanan = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
            'description' => 'Menu nasi, lauk harian, dan hidangan mengenyangkan',
        ]);

        $catMinuman = Category::create([
            'name' => 'Minuman & Kopi',
            'slug' => 'minuman-dan-kopi',
            'description' => 'Kopi susu, teh racik, dan minuman segar dingin',
        ]);

        $catKudapan = Category::create([
            'name' => 'Kudapan & Jajanan',
            'slug' => 'kudapan-dan-jajanan',
            'description' => 'Gorengan hangat, kue tradisional, dan camilan sela kuliah',
        ]);

        $catPaket = Category::create([
            'name' => 'Paket Rapat & Acara',
            'slug' => 'paket-rapat-dan-acara',
            'description' => 'Nasi kotak dan snack box untuk kegiatan himpunan atau kampus',
        ]);

        // 5. Data Booth UMKM
        $booth1 = Booth::create([
            'user_id' => $penjual1->id,
            'name' => 'Dapur Nusantara Bu Sari',
            'slug' => 'dapur-nusantara-bu-sari',
            'description' => 'Menyediakan menu makan siang rumahan higienis dengan bumbu rempah segar, dimasak setiap pagi untuk civitas kampus.',
            'location' => 'Booth Koperasi Blok A-01',
            'phone' => '081288001101',
            'payment_info' => 'Tunai di Booth A-01 atau Transfer Bank Mandiri 1260004455667 a.n. Sari Rahmawati',
            'is_open' => true,
        ]);

        $booth2 = Booth::create([
            'user_id' => $penjual2->id,
            'name' => 'Kedai Seduh Kampus',
            'slug' => 'kedai-seduh-kampus',
            'description' => 'Kedai kopi susu gula aren, teh lemon segar, dan coklat dingin dengan biji kopi lokal Nusantara.',
            'location' => 'Booth Koperasi Blok A-02',
            'phone' => '081288001102',
            'payment_info' => 'Tunai di Booth A-02 atau Transfer BCA 5420112233 a.n. Dimas Prasetyo',
            'is_open' => true,
        ]);

        $booth3 = Booth::create([
            'user_id' => $penjual3->id,
            'name' => 'Jajanan Pasar Pak Hendra',
            'slug' => 'jajanan-pasar-pak-hendra',
            'description' => 'Aneka risoles ragout ayam, pastel tutup, lemper bakar, dan paket snack box kegiatan mahasiswa.',
            'location' => 'Booth Koperasi Blok B-01',
            'phone' => '081288001103',
            'payment_info' => 'Tunai di Booth B-01 atau Transfer BRI 033201009988501 a.n. Hendra Wijaya',
            'is_open' => true,
        ]);

        // 6. Data Produk
        $prodNasiAyam = Product::create([
            'booth_id' => $booth1->id,
            'category_id' => $catMakanan->id,
            'name' => 'Nasi Ayam Bakar Madu Komplit',
            'slug' => 'nasi-ayam-bakar-madu-komplit',
            'description' => 'Nasi putih hangat dengan ayam bakar bumbu madu, tahu, tempe, lalapan segar, dan sambal terasi matang.',
            'price' => 22000,
            'stock' => 25,
            'is_available' => true,
        ]);

        $prodSotoBetawi = Product::create([
            'booth_id' => $booth1->id,
            'category_id' => $catMakanan->id,
            'name' => 'Nasi Soto Daging Kuah Susu',
            'slug' => 'nasi-soto-daging-kuah-susu',
            'description' => 'Soto daging sapi empuk dengan kuah susu gurih tanpa santan pekat, dilengkapi emping, tomat, dan nasi putih.',
            'price' => 25000,
            'stock' => 18,
            'is_available' => true,
        ]);

        $prodTahuIsi = Product::create([
            'booth_id' => $booth1->id,
            'category_id' => $catKudapan->id,
            'name' => 'Tahu Walik Crispy Isi Ayam (Isi 4)',
            'slug' => 'tahu-walik-crispy-isi-ayam',
            'description' => 'Satu porsi berisi 4 potong tahu walik renyah dengan isian olahan daging ayam dan saus sambal petis.',
            'price' => 12000,
            'stock' => 30,
            'is_available' => true,
        ]);

        $prodKopiAren = Product::create([
            'booth_id' => $booth2->id,
            'category_id' => $catMinuman->id,
            'name' => 'Es Kopi Susu Gula Aren Asli',
            'slug' => 'es-kopi-susu-gula-aren-asli',
            'description' => 'Perpaduan espresso robusta-arabika dengan susu segar dingin dan gula aren organik Lebak.',
            'price' => 15000,
            'stock' => 40,
            'is_available' => true,
        ]);

        $prodLemonTea = Product::create([
            'booth_id' => $booth2->id,
            'category_id' => $catMinuman->id,
            'name' => 'Es Teh Lemon Madu Segar',
            'slug' => 'es-teh-lemon-madu-segar',
            'description' => 'Seduhan daun teh melati pilihan dengan perasan jeruk lemon asli dan madu murni.',
            'price' => 12000,
            'stock' => 35,
            'is_available' => true,
        ]);

        $prodCoklatDingin = Product::create([
            'booth_id' => $booth2->id,
            'category_id' => $catMinuman->id,
            'name' => 'Es Coklat Klasik Koperasi',
            'slug' => 'es-coklat-klasik-koperasi',
            'description' => 'Minuman coklat kental dingin dari bubuk kakao pilihan tanpa pemanis buatan (produk baru belum memiliki ulasan).',
            'price' => 14000,
            'stock' => 20,
            'is_available' => true,
        ]);

        $prodRisoles = Product::create([
            'booth_id' => $booth3->id,
            'category_id' => $catKudapan->id,
            'name' => 'Risoles Ragout Ayam Keju (Isi 3)',
            'slug' => 'risoles-ragout-ayam-keju',
            'description' => 'Tiga buah risoles kulit lembut berisi ragout ayam suwir, wortel, kentang, dan keju cheddar.',
            'price' => 15000,
            'stock' => 32,
            'is_available' => true,
        ]);

        $prodSnackBox = Product::create([
            'booth_id' => $booth3->id,
            'category_id' => $catPaket->id,
            'name' => 'Paket Snack Box Seminar (4 Kue + Air)',
            'slug' => 'paket-snack-box-seminar',
            'description' => 'Kotak kudapan berisi risoles ragout, lemper ayam bakar, kue lumpur kentang, bolu kukus, dan air mineral cup.',
            'price' => 18000,
            'stock' => 50,
            'is_available' => true,
        ]);

        // 7. Data Transaksi Pesanan & Rating Nyata untuk Pengujian
        // Pesanan 1: Selesai (Siap) di Booth 1 oleh Pembeli 1
        $order1 = Order::create([
            'order_code' => 'INV-20261024-1001',
            'user_id' => $pembeli1->id,
            'booth_id' => $booth1->id,
            'total_price' => 56000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Tunai di Booth',
            'notes' => 'Sambal dipisah, diambil jam 12.15 siang.',
            'ordered_at' => now()->subDays(2),
        ]);

        OrderDetail::create([
            'order_id' => $order1->id,
            'product_id' => $prodNasiAyam->id,
            'quantity' => 2,
            'unit_price' => 22000,
            'subtotal' => 44000,
        ]);

        OrderDetail::create([
            'order_id' => $order1->id,
            'product_id' => $prodTahuIsi->id,
            'quantity' => 1,
            'unit_price' => 12000,
            'subtotal' => 12000,
        ]);

        Rating::create([
            'order_id' => $order1->id,
            'product_id' => $prodNasiAyam->id,
            'user_id' => $pembeli1->id,
            'stars' => 5,
            'comment' => 'Ayam bakarnya empuk, bumbu madunya meresap sampai ke dalam dan porsinya pas untuk makan siang.',
        ]);

        Rating::create([
            'order_id' => $order1->id,
            'product_id' => $prodTahuIsi->id,
            'user_id' => $pembeli1->id,
            'stars' => 4,
            'comment' => 'Tahunya renyah dan masih hangat saat diambil di booth.',
        ]);

        // Pesanan 2: Selesai (Siap) di Booth 1 oleh Pembeli 2
        $order2 = Order::create([
            'order_code' => 'INV-20261025-1002',
            'user_id' => $pembeli2->id,
            'booth_id' => $booth1->id,
            'total_price' => 47000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Transfer Manual',
            'notes' => 'Mohon kuah soto dipisah.',
            'ordered_at' => now()->subDay(),
        ]);

        OrderDetail::create([
            'order_id' => $order2->id,
            'product_id' => $prodNasiAyam->id,
            'quantity' => 1,
            'unit_price' => 22000,
            'subtotal' => 22000,
        ]);

        OrderDetail::create([
            'order_id' => $order2->id,
            'product_id' => $prodSotoBetawi->id,
            'quantity' => 1,
            'unit_price' => 25000,
            'subtotal' => 25000,
        ]);

        Rating::create([
            'order_id' => $order2->id,
            'product_id' => $prodNasiAyam->id,
            'user_id' => $pembeli2->id,
            'stars' => 5,
            'comment' => 'Sambalnya mantap dan pelayanan Bu Sari sangat cepat.',
        ]);

        Rating::create([
            'order_id' => $order2->id,
            'product_id' => $prodSotoBetawi->id,
            'user_id' => $pembeli2->id,
            'stars' => 5,
            'comment' => 'Kuah susunya gurih dan potongan daging sapinya banyak.',
        ]);

        // Pesanan 3: Selesai (Siap) di Booth 1 oleh Pembeli 3
        $order3 = Order::create([
            'order_code' => 'INV-20261025-1003',
            'user_id' => $pembeli3->id,
            'booth_id' => $booth1->id,
            'total_price' => 22000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Tunai di Booth',
            'notes' => null,
            'ordered_at' => now()->subHours(20),
        ]);

        OrderDetail::create([
            'order_id' => $order3->id,
            'product_id' => $prodNasiAyam->id,
            'quantity' => 1,
            'unit_price' => 22000,
            'subtotal' => 22000,
        ]);

        Rating::create([
            'order_id' => $order3->id,
            'product_id' => $prodNasiAyam->id,
            'user_id' => $pembeli3->id,
            'stars' => 5,
            'comment' => 'Langganan makan siang setiap selesai praktikum.',
        ]);

        // Pesanan 4: Selesai (Siap) di Booth 2 oleh Pembeli 1 & 2
        $order4 = Order::create([
            'order_code' => 'INV-20261025-2001',
            'user_id' => $pembeli1->id,
            'booth_id' => $booth2->id,
            'total_price' => 42000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Tunai di Booth',
            'notes' => 'Es kopi less ice.',
            'ordered_at' => now()->subHours(18),
        ]);

        OrderDetail::create([
            'order_id' => $order4->id,
            'product_id' => $prodKopiAren->id,
            'quantity' => 2,
            'unit_price' => 15000,
            'subtotal' => 30000,
        ]);

        OrderDetail::create([
            'order_id' => $order4->id,
            'product_id' => $prodLemonTea->id,
            'quantity' => 1,
            'unit_price' => 12000,
            'subtotal' => 12000,
        ]);

        Rating::create([
            'order_id' => $order4->id,
            'product_id' => $prodKopiAren->id,
            'user_id' => $pembeli1->id,
            'stars' => 5,
            'comment' => 'Takaran kopi dan gula arennya seimbang, tidak terlalu manis.',
        ]);

        Rating::create([
            'order_id' => $order4->id,
            'product_id' => $prodLemonTea->id,
            'user_id' => $pembeli1->id,
            'stars' => 4,
            'comment' => 'Segar diminum siang hari.',
        ]);

        $order5 = Order::create([
            'order_code' => 'INV-20261025-2002',
            'user_id' => $pembeli2->id,
            'booth_id' => $booth2->id,
            'total_price' => 15000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Tunai di Booth',
            'notes' => 'Normal sugar.',
            'ordered_at' => now()->subHours(12),
        ]);

        OrderDetail::create([
            'order_id' => $order5->id,
            'product_id' => $prodKopiAren->id,
            'quantity' => 1,
            'unit_price' => 15000,
            'subtotal' => 15000,
        ]);

        Rating::create([
            'order_id' => $order5->id,
            'product_id' => $prodKopiAren->id,
            'user_id' => $pembeli2->id,
            'stars' => 5,
            'comment' => 'Kopi favorit di area koperasi kampus.',
        ]);

        // Pesanan 6: Selesai (Siap) di Booth 3 oleh Pembeli 1 (belum diberi rating pada Snack Box agar bisa diuji fitur beri rating!)
        $order6 = Order::create([
            'order_code' => 'INV-20261026-3001',
            'user_id' => $pembeli1->id,
            'booth_id' => $booth3->id,
            'total_price' => 48000,
            'status' => Order::STATUS_SIAP,
            'payment_method' => 'Transfer Manual',
            'notes' => 'Untuk rapat kelompok KP.',
            'ordered_at' => now()->subHours(5),
        ]);

        OrderDetail::create([
            'order_id' => $order6->id,
            'product_id' => $prodRisoles->id,
            'quantity' => 2,
            'unit_price' => 15000,
            'subtotal' => 30000,
        ]);

        OrderDetail::create([
            'order_id' => $order6->id,
            'product_id' => $prodSnackBox->id,
            'quantity' => 1,
            'unit_price' => 18000,
            'subtotal' => 18000,
        ]);

        Rating::create([
            'order_id' => $order6->id,
            'product_id' => $prodRisoles->id,
            'user_id' => $pembeli1->id,
            'stars' => 5,
            'comment' => 'Isian ragout ayam kejunya padat dan kulitnya lembut.',
        ]);

        // Pesanan 7: Sedang Diproses di Booth 1 oleh Pembeli 1
        $order7 = Order::create([
            'order_code' => 'INV-20261026-1004',
            'user_id' => $pembeli1->id,
            'booth_id' => $booth1->id,
            'total_price' => 37000,
            'status' => Order::STATUS_DIPROSES,
            'payment_method' => 'Tunai di Booth',
            'notes' => 'Tidak pakai bawang goreng.',
            'ordered_at' => now()->subHour(),
        ]);

        OrderDetail::create([
            'order_id' => $order7->id,
            'product_id' => $prodSotoBetawi->id,
            'quantity' => 1,
            'unit_price' => 25000,
            'subtotal' => 25000,
        ]);

        OrderDetail::create([
            'order_id' => $order7->id,
            'product_id' => $prodTahuIsi->id,
            'quantity' => 1,
            'unit_price' => 12000,
            'subtotal' => 12000,
        ]);

        // Pesanan 8: Baru Masuk (Status: Pesanan) di Booth 1 oleh Pembeli 2
        $order8 = Order::create([
            'order_code' => 'INV-20261026-1005',
            'user_id' => $pembeli2->id,
            'booth_id' => $booth1->id,
            'total_price' => 44000,
            'status' => Order::STATUS_PESANAN,
            'payment_method' => 'Tunai di Booth',
            'notes' => 'Diambil jam 13.00.',
            'ordered_at' => now()->subMinutes(20),
        ]);

        OrderDetail::create([
            'order_id' => $order8->id,
            'product_id' => $prodNasiAyam->id,
            'quantity' => 2,
            'unit_price' => 22000,
            'subtotal' => 44000,
        ]);
    }
}
