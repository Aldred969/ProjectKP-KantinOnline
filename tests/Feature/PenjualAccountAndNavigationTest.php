<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenjualAccountAndNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_is_redirected_from_home_and_booths_and_navbar_hides_them(): void
    {
        $penjual = User::create([
            'name' => 'Bu Sari',
            'email' => 'sari@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Dapur Bu Sari',
            'slug' => 'dapur-bu-sari',
            'is_open' => true,
        ]);

        // Penjual diarahkan ke dashboard penjual jika mengakses Beranda atau Daftar Booth
        $this->actingAs($penjual)->get(route('home'))->assertRedirect(route('penjual.dashboard'));
        $this->actingAs($penjual)->get(route('booths.index'))->assertRedirect(route('penjual.dashboard'));

        // Navbar pada dashboard penjual tidak menampilkan Beranda & Daftar Warung, namun menampilkan Akun & Keamanan
        $this->actingAs($penjual)
            ->get(route('penjual.dashboard'))
            ->assertOk()
            ->assertDontSee('>Beranda<', false)
            ->assertDontSee('Daftar Warung')
            ->assertSee('Akun & Keamanan', false);
    }

    public function test_penjual_can_update_email_and_password_on_account_page(): void
    {
        $penjual = User::create([
            'name' => 'Pak Hendra',
            'email' => 'hendra@umkm.test',
            'password' => Hash::make('awal12345'),
            'role' => User::ROLE_PENJUAL,
        ]);

        Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Outlet Pak Hendra',
            'slug' => 'outlet-pak-hendra',
            'is_open' => true,
        ]);

        // Buka halaman User Control Penjual
        $this->actingAs($penjual)
            ->get(route('penjual.account.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Akun & Keamanan', false)
            ->assertSee('hendra@umkm.test');

        // Ubah email login & nama
        $this->actingAs($penjual)
            ->put(route('penjual.account.email'), [
                'name' => 'Hendra Wijaya',
                'email' => 'hendra.baru@umkm.test',
            ])
            ->assertRedirect(route('penjual.account.edit'))
            ->assertSessionHas('success');

        $penjual->refresh();
        $this->assertSame('Hendra Wijaya', $penjual->name);
        $this->assertSame('hendra.baru@umkm.test', $penjual->email);
        $this->assertSame(User::ROLE_PENJUAL, $penjual->role);

        // Gagal ubah password jika kata sandi saat ini salah
        $this->actingAs($penjual)
            ->put(route('penjual.account.password'), [
                'current_password' => 'passwordsalah',
                'password' => 'barusecure999',
                'password_confirmation' => 'barusecure999',
            ])
            ->assertSessionHasErrors('current_password');

        // Berhasil ubah password jika kata sandi saat ini benar
        $this->actingAs($penjual)
            ->put(route('penjual.account.password'), [
                'current_password' => 'awal12345',
                'password' => 'barusecure999',
                'password_confirmation' => 'barusecure999',
            ])
            ->assertRedirect(route('penjual.account.edit'))
            ->assertSessionHas('success');

        $penjual->refresh();
        $this->assertTrue(Hash::check('barusecure999', $penjual->password));
        $this->assertFalse(Hash::check('awal12345', $penjual->password));
    }

    public function test_non_penjual_cannot_access_penjual_account_page(): void
    {
        $pembeli = User::create([
            'name' => 'Pembeli Uji',
            'email' => 'pembeli@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'admin@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($pembeli)->get(route('penjual.account.edit'))->assertForbidden();
        $this->actingAs($admin)->get(route('penjual.account.edit'))->assertForbidden();
    }
}
