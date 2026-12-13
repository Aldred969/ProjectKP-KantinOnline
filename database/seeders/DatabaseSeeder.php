<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Hanya menyiapkan akun Admin (Kepala Koperasi UMKM) dan 3 kategori produk kantin.
     * Akun Penjual/Outlet dibuat oleh Kepala Koperasi, sedangkan akun Pembeli mendaftar mandiri.
     */
    public function run(): void
    {
        // 1. Akun Admin (Kepala Koperasi UMKM)
        User::firstOrCreate(
            ['email' => 'admin@koperasi.unsada.ac.id'],
            [
                'name' => 'Drs. Bambang Suryono (Kepala Koperasi UMKM)',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'phone' => '08119001122',
                'address' => 'Gedung Koperasi & IJK Universitas Darma Persada, Jakarta Timur',
            ]
        );

        // 2. Tiga Kategori Produk Kantin Utama
        $categories = [
            [
                'name' => 'Makanan Berat',
                'slug' => 'makanan-berat',
                'description' => 'Menu nasi, lauk harian, mie, dan hidangan mengenyangkan di kantin',
            ],
            [
                'name' => 'Makanan Ringan',
                'slug' => 'makanan-ringan',
                'description' => 'Gorengan hangat, kue, jajanan pasar, dan camilan sela kuliah',
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman',
                'description' => 'Kopi susu, teh racik, jus, dan aneka minuman segar kantin',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
