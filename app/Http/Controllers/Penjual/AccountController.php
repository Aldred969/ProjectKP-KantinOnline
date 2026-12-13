<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Menampilkan halaman User Control Penjual (pengaturan ubah email login, profil pemilik, dan kata sandi).
     */
    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $booth = $this->getOwnedBooth($user);

        return view('penjual.account.edit', [
            'user' => $user,
            'booth' => $booth,
        ]);
    }

    /**
     * Memperbarui nama pemilik, email login, kontak, dan alamat Penjual sekaligus menyinkronkan nomor telepon booth.
     */
    public function updateEmail(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $booth = $this->getOwnedBooth($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama pemilik outlet wajib diisi.',
            'email.required' => 'Alamat email login wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan oleh akun lain.',
            'phone.max' => 'Nomor telepon maksimal 25 karakter.',
            'address.max' => 'Alamat maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($user, $booth, $validated) {
            $user->name = trim((string) $validated['name']);
            $user->email = trim((string) $validated['email']);

            if (array_key_exists('phone', $validated) && $validated['phone'] !== null && trim((string) $validated['phone']) !== '') {
                $cleanPhone = trim((string) $validated['phone']);
                $user->phone = $cleanPhone;
                $booth->phone = $cleanPhone;
                $booth->save();
            }

            if (array_key_exists('address', $validated) && $validated['address'] !== null) {
                $user->address = trim((string) $validated['address']) ?: null;
            }

            $user->save();
        });

        Auth::setUser($user->fresh());

        return redirect()
            ->route('penjual.account.edit')
            ->with('success', 'Data akun dan alamat email login Anda berhasil diperbarui (' . $user->email . ').');
    }

    /**
     * Memperbarui kata sandi akun Penjual setelah memverifikasi kata sandi saat ini.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk verifikasi keamanan.',
            'current_password.current_password' => 'Kata sandi saat ini yang Anda masukkan tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        Auth::setUser($user->fresh());
        $request->session()->regenerate();

        return redirect()
            ->route('penjual.account.edit')
            ->with('success', 'Kata sandi akun Penjual Anda berhasil diperbarui. Gunakan kata sandi baru pada sesi login berikutnya.');
    }

    protected function getOwnedBooth(User $user): Booth
    {
        return Booth::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Booth ' . $user->name,
                'slug' => Str::slug('booth-' . $user->name . '-' . $user->id),
                'description' => 'Booth UMKM kuliner anggota Koperasi Universitas Darma Persada.',
                'location' => 'Area Koperasi Kampus UNSADA',
                'phone' => $user->phone,
                'payment_info' => 'Tunai saat pengambilan di Booth',
                'is_open' => true,
            ]
        );
    }
}
