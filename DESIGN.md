# DESIGN.md - Booth Online UMKM (Koperasi Kampus)

## 1. Identitas & Karakter Produk
- **Nama Sistem:** Booth Online UMKM (Unit Koperasi / IJK Universitas Darma Persada)
- **Pengguna Utama:** Pembeli (Mahasiswa, Dosen, Staf, Umum), Penjual (Pelaku UMKM Makanan & Minuman), dan Kepala Koperasi UMKM (Admin).
- **Karakter Visual:** Rapi, institusional, transparan, dan berfokus pada kejelasan informasi produk kuliner, harga, status pesanan, serta laporan penjualan tiap outlet.

## 2. Palet Warna (Maksimal 2 Warna Inti + 1 Aksen + Netral)
- **Warna Inti 1 (Navy Koperasi):** `#1B365D` (Digunakan pada bilah navigasi utama, header informasi koperasi, dan tombol sekunder institusional. Rasio kontras dengan `#FFFFFF` adalah 11.9:1, lulus WCAG AAA).
- **Warna Inti 2 (Hijau Operasional):** `#157347` (Digunakan untuk penanda booth buka, stok tersedia, dan status pesanan `Siap`).
- **Warna Aksen (Ambar UMKM):** `#B45309` untuk teks/aksen gelap pada latar `#FEF3C7`, serta `#D97706` untuk indikator bintang rating dan sorotan Produk Unggulan.
- **Warna Netral:** Latar halaman `#F8FAFC`, permukaan kartu `#FFFFFF`, teks utama `#0F172A`, teks sekunder `#475569` (rasio kontras terhadap putih 7.5:1, lulus WCAG AA), garis batas `#E2E8F0`.

## 3. Tipografi & Hierarki
- **Font Utama:** `'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif` (Alasan: proporsi angka dan huruf Bahasa Indonesia sangat jelas pada ukuran kecil di ponsel maupun tabel laporan koperasi).
- **Font Kode Pesanan:** `'JetBrains Mono', 'Consolas', monospace` (Alasan: hanya digunakan khusus untuk kode referensi transaksi seperti `INV-20261026-0001` agar mudah dibaca ulang saat pengambilan pesanan di booth).

## 4. Tiga Dial Liveliness
- `Dial: ENERGY 1 / RHYTHM 2 / MOTION 1`
- **ENERGY 1 (Calm):** Menonjolkan foto makanan/minuman asli, harga, dan status pesanan tanpa dekorasi berlebihan.
- **RHYTHM 2 (Balanced):** Bagian Beranda memvariasikan komposisi antara bilah pencarian katalog, sorotan Produk Unggulan berbobot, direktori Booth, dan grid produk.
- **MOTION 1 (Hover states only):** Transisi halus pada fokus input dan tombol tanpa animasi melayang yang mengganggu transaksi.

## 5. Alasan Keputusan Visual (R-31)
- **Mengapa warna Navy `#1B365D` & Ambar `#B45309`:** Merepresentasikan identitas koperasi perguruan tinggi yang tertib sekaligus menonjolkan kehangatan produk kuliner UMKM.
- **Mengapa layout berbasis direktori & kartu fungsional:** Pembeli ingin segera membandingkan nama booth, harga produk, stok, dan skor rating asli tanpa terhalang *hero* promosi kosong.
- **Mengapa tidak ada angka/klaim promosi fiktif:** Seluruh angka rating, jumlah ulasan, dan statistik penjualan diambil 100% dari kueri database MySQL secara *real-time*.
