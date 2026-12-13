<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_profile_details(): void
    {
        $admin = User::create([
            'name' => 'Drs. Bambang Suryono',
            'email' => 'admin@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
            'phone' => '08119001122',
            'address' => 'Gedung Koperasi UNSADA',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Profil & Keamanan Admin', false)
            ->assertSee('admin@koperasi.unsada.ac.id');

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Bambang Suryono, M.M.',
            'email' => 'kepala.koperasi@unsada.ac.id',
            'phone' => '08119009988',
            'address' => 'Gedung Rektorat & Koperasi UNSADA',
            'role' => User::ROLE_PEMBELI, // role tidak boleh berubah
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Bambang Suryono, M.M.', $admin->name);
        $this->assertSame('kepala.koperasi@unsada.ac.id', $admin->email);
        $this->assertSame('08119009988', $admin->phone);
        $this->assertSame('Gedung Rektorat & Koperasi UNSADA', $admin->address);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
    }

    public function test_admin_can_change_password_with_valid_current_password(): void
    {
        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'admin@koperasi.unsada.ac.id',
            'password' => Hash::make('adminlama123'),
            'role' => User::ROLE_ADMIN,
            'phone' => '081100001111',
            'address' => 'Koperasi UNSADA',
        ]);

        // Ditolak bila kata sandi saat ini salah
        $this->actingAs($admin)
            ->put(route('admin.profile.password'), [
                'current_password' => 'salahpassword',
                'password' => 'adminbaru456',
                'password_confirmation' => 'adminbaru456',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('adminlama123', $admin->fresh()->password));

        // Berhasil bila kata sandi saat ini benar
        $this->actingAs($admin)
            ->put(route('admin.profile.password'), [
                'current_password' => 'adminlama123',
                'password' => 'adminbaru456',
                'password_confirmation' => 'adminbaru456',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success');

        $admin->refresh();
        $this->assertTrue(Hash::check('adminbaru456', $admin->password));
        $this->assertFalse(Hash::check('adminlama123', $admin->password));
    }

    public function test_non_admin_roles_cannot_access_admin_profile(): void
    {
        $penjual = User::create([
            'name' => 'Penjual',
            'email' => 'penjual@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $pembeli = User::create([
            'name' => 'Pembeli',
            'email' => 'pembeli@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $this->actingAs($penjual)->get(route('admin.profile.edit'))->assertForbidden();
        $this->actingAs($pembeli)->get(route('admin.profile.edit'))->assertForbidden();
    }
}
