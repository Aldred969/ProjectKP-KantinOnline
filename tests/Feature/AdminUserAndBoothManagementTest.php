<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserAndBoothManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_pembeli_penjual_and_admin_accounts_and_filter_users(): void
    {
        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'kepala@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        // 1. Admin membuat akun Pembeli
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => User::ROLE_PEMBELI,
                'name' => 'Mahasiswa Baru',
                'email' => 'mhs.baru@unsada.ac.id',
                'phone' => '081311112222',
                'address' => 'Fakultas Teknik UNSADA',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $pembeli = User::where('email', 'mhs.baru@unsada.ac.id')->firstOrFail();
        $this->assertSame(User::ROLE_PEMBELI, $pembeli->role);
        $this->assertTrue(Hash::check('password123', $pembeli->password));
        $this->assertDatabaseMissing('booths', ['user_id' => $pembeli->id]);

        // 2. Admin membuat akun Penjual -> otomatis membuat warung tanpa tambahan kata "Outlet" & mengarahkan ke edit warung
        $responsePenjual = $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => User::ROLE_PENJUAL,
                'name' => 'Warung Bu Dewi',
                'email' => 'dewi@umkm.test',
                'phone' => '081233334444',
                'address' => 'Blok C-04',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $penjual = User::where('email', 'dewi@umkm.test')->firstOrFail();
        $booth = Booth::where('user_id', $penjual->id)->firstOrFail();

        $responsePenjual
            ->assertRedirect(route('admin.booths.edit', $booth))
            ->assertSessionHas('success');

        $this->assertSame('Warung Bu Dewi', $booth->name);
        $this->assertSame('081233334444', $booth->phone);

        // 3. Admin membuat akun Admin tambahan
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => User::ROLE_ADMIN,
                'name' => 'Wakil Koperasi',
                'email' => 'wakil@koperasi.unsada.ac.id',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'wakil@koperasi.unsada.ac.id',
            'role' => User::ROLE_ADMIN,
        ]);

        // 4. Halaman daftar user & filter role berfungsi benar
        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'penjual']))
            ->assertOk()
            ->assertSee('Warung Bu Dewi')
            ->assertSee(route('admin.booths.edit', $booth))
            ->assertDontSee('Mahasiswa Baru');
    }

    public function test_admin_can_edit_warung_profile_including_photo_qris_and_phone_sync(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'admin.editwarung@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $penjual = User::create([
            'name' => 'Pak Hendra',
            'email' => 'hendra@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
            'phone' => '081200001111',
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Pak Hendra',
            'slug' => 'pak-hendra-1',
            'description' => 'Deskripsi lama',
            'location' => 'Belum diatur',
            'phone' => '081200001111',
            'payment_info' => 'Tunai',
            'is_open' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.booths.edit', $booth))
            ->assertOk()
            ->assertSee('Edit Profil Warung: Pak Hendra')
            ->assertSee('hendra@umkm.test');

        $photoFile = UploadedFile::fake()->image('warung-hendra.jpg', 400, 300);
        $qrisFile = UploadedFile::fake()->image('qris-hendra.png', 300, 300);

        $this->actingAs($admin)
            ->put(route('admin.booths.update', $booth), [
                'name' => 'Warung Soto Pak Hendra',
                'location' => 'Kantin Blok A-05',
                'phone' => '081299998888',
                'bank_account' => 'BRI 1122334455 a.n. Hendra',
                'payment_info' => 'Transfer BRI atau scan QRIS sebelum konfirmasi pesanan',
                'description' => 'Menyediakan soto ayam dan soto daging hangat.',
                'is_open' => '0',
                'photo' => $photoFile,
                'qris_image' => $qrisFile,
            ])
            ->assertRedirect(route('admin.booths.edit', $booth))
            ->assertSessionHas('success');

        $booth->refresh();
        $penjual->refresh();

        $this->assertSame('Warung Soto Pak Hendra', $booth->name);
        $this->assertSame('warung-soto-pak-hendra', $booth->slug);
        $this->assertSame('Kantin Blok A-05', $booth->location);
        $this->assertSame('081299998888', $booth->phone);
        $this->assertSame('081299998888', $penjual->phone);
        $this->assertSame('BRI 1122334455 a.n. Hendra', $booth->bank_account);
        $this->assertFalse($booth->is_open);
        $this->assertNotNull($booth->photo);
        $this->assertNotNull($booth->qris_image);
        Storage::disk('public')->assertExists($booth->photo);
        Storage::disk('public')->assertExists($booth->qris_image);

        // Perubahan langsung tampil di halaman publik warung & halaman edit profil penjual
        $this->get(route('booths.show', $booth->slug))
            ->assertOk()
            ->assertSee('Warung Soto Pak Hendra')
            ->assertSee('Kantin Blok A-05')
            ->assertSee('081299998888');

        $this->actingAs($penjual)
            ->get(route('penjual.booth.edit'))
            ->assertOk()
            ->assertSee('Warung Soto Pak Hendra')
            ->assertSee('BRI 1122334455 a.n. Hendra');
    }

    public function test_non_admin_users_cannot_access_admin_user_or_booth_management_routes(): void
    {
        $penjual = User::create([
            'name' => 'Penjual RBAC',
            'email' => 'penjual.rbac@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $pembeli = User::create([
            'name' => 'Pembeli RBAC',
            'email' => 'pembeli.rbac@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Warung RBAC',
            'slug' => 'warung-rbac',
            'is_open' => true,
        ]);

        foreach ([$penjual, $pembeli] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.users.create'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.users.store'), [])->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.users.password.edit', $penjual))->assertForbidden();
            $this->actingAs($nonAdmin)->put(route('admin.users.password.update', $penjual), [])->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.booths.edit', $booth))->assertForbidden();
            $this->actingAs($nonAdmin)->put(route('admin.booths.update', $booth), [])->assertForbidden();
        }
    }

    public function test_admin_can_reset_user_password_and_all_roles_render_upgraded_password_card(): void
    {
        $admin = User::create([
            'name' => 'Kepala Koperasi Reset',
            'email' => 'admin.resetuser@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $penjual = User::create([
            'name' => 'Penjual Lupa Sandi',
            'email' => 'penjual.lupa@umkm.test',
            'password' => Hash::make('sandilama123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $pembeli = User::create([
            'name' => 'Pembeli Uji UI',
            'email' => 'pembeli.ui@mahasiswa.test',
            'password' => Hash::make('sandilama123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        // 1. Halaman Kelola User menampilkan tombol Reset Sandi untuk akun lain
        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Reset Sandi')
            ->assertSee(route('admin.users.password.edit', $penjual))
            ->assertSee(route('admin.users.password.edit', $pembeli));

        // 2. Admin membuka halaman reset password untuk Penjual
        $this->actingAs($admin)
            ->get(route('admin.users.password.edit', $penjual))
            ->assertOk()
            ->assertSee('Setting / Reset Kata Sandi Pengguna')
            ->assertSee('Buat Sandi Acak')
            ->assertSee('Kriteria Kata Sandi Aman');

        // 3. Admin mengatur ulang kata sandi Penjual
        $this->actingAs($admin)
            ->put(route('admin.users.password.update', $penjual), [
                'password' => 'SandiBaruKuat99',
                'password_confirmation' => 'SandiBaruKuat99',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $penjual->refresh();
        $this->assertTrue(Hash::check('SandiBaruKuat99', $penjual->password));
        $this->assertFalse(Hash::check('sandilama123', $penjual->password));

        // 4. Admin diarahkan ke Profil Admin jika mencoba reset akun sendiri lewat endpoint user lain
        $this->actingAs($admin)
            ->get(route('admin.users.password.edit', $admin))
            ->assertRedirect(route('admin.profile.edit'));

        // 5. Semua 3 halaman pengaturan role menampilkan komponen Ubah Kata Sandi yang telah diperbarui
        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('data-pwd-card="adminSelfPwd"', false)
            ->assertSee('Kekuatan kata sandi')
            ->assertSee('Kriteria Kata Sandi Aman');

        $this->actingAs($penjual)
            ->get(route('penjual.account.edit'))
            ->assertOk()
            ->assertSee('data-pwd-card="penjualSelfPwd"', false)
            ->assertSee('Kekuatan kata sandi')
            ->assertSee('Kriteria Kata Sandi Aman');

        $this->actingAs($pembeli)
            ->get(route('pembeli.profile.edit'))
            ->assertOk()
            ->assertSee('data-pwd-card="pembeliSelfPwd"', false)
            ->assertSee('Kekuatan kata sandi')
            ->assertSee('Kriteria Kata Sandi Aman');
    }
}
