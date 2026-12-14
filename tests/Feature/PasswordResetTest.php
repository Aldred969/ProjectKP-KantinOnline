<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_rendered_and_login_has_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request'));

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Lupa Kata Sandi')
            ->assertSee('Pemulihan Akses Akun Pembeli');
    }

    public function test_pembeli_can_request_password_reset_link_and_reset_password(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Pembeli Uji Reset',
            'email' => 'reset@mahasiswa.test',
            'password' => Hash::make('oldpassword123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        // 1. Kirim permintaan lupa password (akun Pembeli diizinkan)
        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $capturedToken = null;
        Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use (&$capturedToken) {
            $capturedToken = $notification->token;

            return ! empty($capturedToken);
        });

        $this->assertNotNull($capturedToken);
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $user->email,
        ]);

        // 2. Buka halaman form reset kata sandi
        $this->get(route('password.reset', ['token' => $capturedToken, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru')
            ->assertSee($user->email);

        // 3. Simpan kata sandi baru
        $resetResponse = $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => $user->email,
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $resetResponse->assertRedirect(route('login'));
        $resetResponse->assertSessionHas('success');

        // 4. Token terhapus dan kata sandi baru aktif
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $user->email,
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword456', $user->password));
        $this->assertFalse(Hash::check('oldpassword123', $user->password));

        // 5. Pastikan bisa login dengan kata sandi baru dan Pembeli diarahkan ke halaman Index (Beranda)
        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'newpassword456',
        ])->assertRedirect(route('home'));
    }

    public function test_penjual_and_admin_cannot_use_forgot_password_or_reset_password(): void
    {
        Notification::fake();

        $penjual = User::create([
            'name' => 'Penjual Uji',
            'email' => 'penjualreset@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
        ]);

        $admin = User::create([
            'name' => 'Kepala Koperasi Uji',
            'email' => 'adminreset@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        foreach ([$penjual, $admin] as $restrictedUser) {
            // 1. Ditolak saat meminta tautan reset
            $this->post(route('password.email'), [
                'email' => $restrictedUser->email,
            ])->assertSessionHasErrors('email');

            Notification::assertNotSentTo($restrictedUser, ResetPasswordNotification::class);
            $this->assertDatabaseMissing('password_reset_tokens', [
                'email' => $restrictedUser->email,
            ]);

            // 2. Simulasikan seandainya token ada langsung di broker -> form & submit tetap ditolak
            $forcedToken = Password::createToken($restrictedUser);

            $this->get(route('password.reset', ['token' => $forcedToken, 'email' => $restrictedUser->email]))
                ->assertRedirect(route('password.request'))
                ->assertSessionHasErrors('email');

            $this->post(route('password.update'), [
                'token' => $forcedToken,
                'email' => $restrictedUser->email,
                'password' => 'passwordbaru999',
                'password_confirmation' => 'passwordbaru999',
            ])->assertSessionHasErrors('email');

            // Kata sandi asli tetap tidak berubah
            $this->assertTrue(Hash::check('password123', $restrictedUser->fresh()->password));
        }
    }

    public function test_password_reset_rejects_invalid_token_and_unregistered_email(): void
    {
        $pembeli = User::create([
            'name' => 'Pembeli Uji Invalid',
            'email' => 'pembeliinvalid@mahasiswa.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMBELI,
        ]);

        // Email tidak terdaftar
        $this->post(route('password.email'), [
            'email' => 'tidakada@example.test',
        ])->assertSessionHasErrors('email');

        // Token salah untuk akun Pembeli
        $this->post(route('password.update'), [
            'token' => 'token-palsu-12345',
            'email' => $pembeli->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('email');

        // Kata sandi lama tetap tidak berubah
        $this->assertTrue(Hash::check('password123', $pembeli->fresh()->password));
    }
}
