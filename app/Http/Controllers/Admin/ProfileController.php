<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil dan pengaturan akun Kepala Koperasi UMKM (Admin).
     */
    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $totalBooths = Booth::count();
        $totalSellers = User::where('role', User::ROLE_PENJUAL)->count();
        $totalBuyers = User::where('role', User::ROLE_PEMBELI)->count();

        return view('admin.profile.edit', [
            'user' => $user,
            'totalBooths' => $totalBooths,
            'totalSellers' => $totalSellers,
            'totalBuyers' => $totalBuyers,
        ]);
    }

    /**
     * Memperbarui detail profil dan email login Kepala Koperasi UMKM (Admin).
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lengkap Kepala Koperasi wajib diisi.',
            'email.required' => 'Alamat email login wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan oleh akun lain.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'address.required' => 'Alamat atau unit kantor koperasi wajib diisi.',
        ]);

        $user->name = trim((string) $validated['name']);
        $user->email = trim((string) $validated['email']);
        $user->phone = trim((string) $validated['phone']);
        $user->address = trim((string) $validated['address']);
        $user->save();

        Auth::setUser($user->fresh());

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil akun Kepala Koperasi UMKM berhasil diperbarui.');
    }

    /**
     * Memperbarui kata sandi akun Kepala Koperasi UMKM (Admin).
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
            ->route('admin.profile.edit')
            ->with('success', 'Kata sandi akun Kepala Koperasi berhasil diperbarui. Gunakan kata sandi baru pada sesi login berikutnya.');
    }
}
