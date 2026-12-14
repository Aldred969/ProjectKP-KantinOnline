<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /**
     * Menampilkan formulir permintaan tautan reset kata sandi (Lupa Password).
     */
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Memvalidasi email (khusus akun Pembeli) dan mengirim tautan reset kata sandi menggunakan Password Broker Laravel.
     */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email akun wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = trim((string) $request->input('email'));
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Alamat email tersebut tidak ditemukan pada data pengguna kami.']);
        }

        if (! $user->isPembeli()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Fitur Lupa Kata Sandi hanya tersedia untuk akun Pembeli. Untuk akun Penjual atau Kepala Koperasi, silakan hubungi Kepala Koperasi UMKM.',
                ]);
        }

        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Tautan pengaturan ulang kata sandi telah dikirim ke alamat email Pembeli Anda. Silakan periksa kotak masuk email (atau tautan simulasi lokal di bawah ini).'
            );
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Permintaan terlalu sering. Mohon tunggu 1 menit sebelum meminta tautan reset kembali.']);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Gagal mengirim tautan reset kata sandi. Silakan coba lagi.']);
    }

    /**
     * Menampilkan formulir pembuatan kata sandi baru berdasarkan token reset (khusus Pembeli).
     */
    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        $email = trim((string) $request->query('email', ''));

        if ($email !== '') {
            $user = User::where('email', $email)->first();

            if ($user && ! $user->isPembeli()) {
                return redirect()
                    ->route('password.request')
                    ->withErrors([
                        'email' => 'Fitur Lupa Kata Sandi hanya tersedia untuk akun Pembeli.',
                    ]);
            }
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Memproses pembaruan kata sandi baru setelah memverifikasi role Pembeli dan token reset.
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'token.required' => 'Token reset kata sandi tidak valid.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = trim((string) $request->input('email'));
        $user = User::where('email', $email)->first();

        if ($user && ! $user->isPembeli()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Fitur Lupa Kata Sandi hanya tersedia untuk akun Pembeli. Perubahan kata sandi akun Penjual atau Kepala Koperasi tidak diizinkan melalui halaman ini.',
                ]);
        }

        $status = Password::reset(
            [
                'email' => $email,
                'password' => $request->input('password'),
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $request->input('token'),
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk menggunakan kata sandi baru.');
        }

        $errorMessage = match ($status) {
            Password::INVALID_TOKEN => 'Tautan atau token reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan reset baru.',
            Password::INVALID_USER => 'Alamat email tidak sesuai dengan data akun yang terdaftar.',
            default => 'Gagal mengatur ulang kata sandi. Silakan coba lagi.',
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $errorMessage]);
    }
}
