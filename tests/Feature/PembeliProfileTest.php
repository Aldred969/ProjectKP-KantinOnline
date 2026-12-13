<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PembeliProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembeli_can_view_and_update_profile_details(): void
    {
        $pembeli = User::create([
            'name' => 'Wira Pembeli',
            'email' => 'wira@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
            'phone' => '081200001111',
            'address' => 'Fakultas Teknik UNSADA',
        ]);

        $this->actingAs($pembeli)
            ->get(route('pembeli.profile.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Wira Pembeli')
            ->assertSee('wira@mahasiswa.test')
            ->assertSee('Ubah Kata Sandi');

        $response = $this->actingAs($pembeli)->put(route('pembeli.profile.update'), [
            'name' => 'Wira Buana Updated',
            'email' => 'wira.updated@mahasiswa.test',
            'phone' => '081299998888',
            'address' => 'Gedung FT Lantai 3 UNSADA',
            'role' => User::ROLE_ADMIN, // tidak boleh bisa mengubah role
        ]);

        $response->assertRedirect(route('pembeli.profile.edit'));
        $response->assertSessionHas('success');

        $pembeli->refresh();
        $this->assertSame('Wira Buana Updated', $pembeli->name);
        $this->assertSame('wira.updated@mahasiswa.test', $pembeli->email);
        $this->assertSame('081299998888', $pembeli->phone);
        $this->assertSame('Gedung FT Lantai 3 UNSADA', $pembeli->address);
        $this->assertSame(User::ROLE_PEMBELI, $pembeli->role);
    }

    public function test_pembeli_can_change_password_with_valid_current_password(): void
    {
        $pembeli = User::create([
            'name' => 'Rina Pembeli',
            'email' => 'rina@mahasiswa.test',
            'password' => Hash::make('oldsecret123'),
            'role' => User::ROLE_PEMBELI,
            'phone' => '081300001111',
            'address' => 'Fakultas Ekonomi UNSADA',
        ]);

        // Gagal jika kata sandi saat ini salah
        $this->actingAs($pembeli)
            ->put(route('pembeli.profile.password'), [
                'current_password' => 'salahpassword',
                'password' => 'newsecret456',
                'password_confirmation' => 'newsecret456',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('oldsecret123', $pembeli->fresh()->password));

        // Berhasil jika kata sandi saat ini benar
        $this->actingAs($pembeli)
            ->put(route('pembeli.profile.password'), [
                'current_password' => 'oldsecret123',
                'password' => 'newsecret456',
                'password_confirmation' => 'newsecret456',
            ])
            ->assertRedirect(route('pembeli.profile.edit'))
            ->assertSessionHas('success');

        $pembeli->refresh();
        $this->assertTrue(Hash::check('newsecret456', $pembeli->password));
        $this->assertFalse(Hash::check('oldsecret123', $pembeli->password));
    }

    public function test_non_pembeli_roles_cannot_access_pembeli_profile(): void
    {
        $penjual = User::create([
            'name' => 'Penjual',
            'email' => 'penjual@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'admin@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($penjual)->get(route('pembeli.profile.edit'))->assertForbidden();
        $this->actingAs($admin)->get(route('pembeli.profile.edit'))->assertForbidden();
    }
}
