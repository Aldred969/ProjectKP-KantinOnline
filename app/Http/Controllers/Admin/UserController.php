<?php

namespace App\Http\Controllers\Admin;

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

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun pengguna (Pembeli, Penjual, dan Kepala Koperasi)
     * dilengkapi filter role dan pencarian nama/email.
     */
    public function index(Request $request): View
    {
        $roleFilter = trim((string) $request->query('role', ''));
        $search = trim((string) $request->query('q', ''));

        $usersQuery = User::query()->with('booth');

        if (in_array($roleFilter, [User::ROLE_PEMBELI, User::ROLE_PENJUAL, User::ROLE_ADMIN], true)) {
            $usersQuery->where('role', $roleFilter);
        } else {
            $roleFilter = '';
        }

        if ($search !== '') {
            $usersQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        $users = $usersQuery
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $totalUsers = User::count();
        $totalPembeli = User::where('role', User::ROLE_PEMBELI)->count();
        $totalPenjual = User::where('role', User::ROLE_PENJUAL)->count();
        $totalAdmin = User::where('role', User::ROLE_ADMIN)->count();

        return view('admin.users.index', [
            'users' => $users,
            'roleFilter' => $roleFilter,
            'search' => $search,
            'totalUsers' => $totalUsers,
            'totalPembeli' => $totalPembeli,
            'totalPenjual' => $totalPenjual,
            'totalAdmin' => $totalAdmin,
        ]);
    }

    /**
     * Menampilkan formulir pembuatan akun pengguna baru oleh Kepala Koperasi UMKM (Admin).
     */
    public function create(Request $request): View
    {
        $defaultRole = trim((string) $request->query('role', User::ROLE_PEMBELI));
        if (! in_array($defaultRole, [User::ROLE_PEMBELI, User::ROLE_PENJUAL, User::ROLE_ADMIN], true)) {
            $defaultRole = User::ROLE_PEMBELI;
        }

        return view('admin.users.create', [
            'defaultRole' => $defaultRole,
        ]);
    }

    /**
     * Menyimpan akun pengguna baru ke database.
     * Jika role adalah Penjual, otomatis membuat profil warung awal tanpa tambahan kata "Outlet".
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_PEMBELI, User::ROLE_PENJUAL, User::ROLE_ADMIN])],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'role.required' => 'Peran (role) akun wajib dipilih.',
            'role.in' => 'Peran akun yang dipilih tidak valid.',
            'name.required' => 'Nama lengkap pengguna wajib diisi.',
            'email.required' => 'Alamat email login wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
            'phone.max' => 'Nomor telepon maksimal 25 karakter.',
            'address.max' => 'Alamat atau keterangan unit maksimal 500 karakter.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $cleanName = trim((string) $validated['name']);
        $cleanEmail = trim((string) $validated['email']);
        $cleanPhone = isset($validated['phone']) && trim((string) $validated['phone']) !== ''
            ? trim((string) $validated['phone'])
            : null;
        $cleanAddress = isset($validated['address']) && trim((string) $validated['address']) !== ''
            ? trim((string) $validated['address'])
            : null;

        $result = DB::transaction(function () use ($validated, $cleanName, $cleanEmail, $cleanPhone, $cleanAddress) {
            $newUser = User::create([
                'name' => $cleanName,
                'email' => $cleanEmail,
                'phone' => $cleanPhone,
                'address' => $cleanAddress,
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            $createdBooth = null;

            if ($newUser->isPenjual()) {
                $baseSlug = Str::slug($newUser->name) ?: 'warung-umkm';
                $slug = $baseSlug.'-'.$newUser->id;

                $createdBooth = Booth::create([
                    'user_id' => $newUser->id,
                    'name' => $newUser->name,
                    'slug' => $slug,
                    'description' => 'Profil warung belum dilengkapi.',
                    'location' => 'Belum diatur',
                    'phone' => $cleanPhone,
                    'payment_info' => 'Tunai saat pengambilan di Warung',
                    'is_open' => true,
                ]);
            }

            return [
                'user' => $newUser,
                'booth' => $createdBooth,
            ];
        });

        /** @var User $createdUser */
        $createdUser = $result['user'];
        /** @var Booth|null $createdBooth */
        $createdBooth = $result['booth'];

        $roleLabel = match ($createdUser->role) {
            User::ROLE_ADMIN => 'Kepala Koperasi (Admin)',
            User::ROLE_PENJUAL => 'Penjual / Pemilik Warung',
            default => 'Pembeli',
        };

        if ($createdBooth) {
            return redirect()
                ->route('admin.booths.edit', $createdBooth)
                ->with(
                    'success',
                    'Akun '.$roleLabel.' "'.$createdUser->name.'" ('.$createdUser->email.') berhasil dibuat! Anda dapat langsung melengkapi profil warungnya di halaman ini.'
                );
        }

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'Akun '.$roleLabel.' "'.$createdUser->name.'" ('.$createdUser->email.') berhasil dibuat dan siap digunakan untuk login.'
            );
    }

    /**
     * Menampilkan formulir pengaturan / reset kata sandi untuk akun pengguna tertentu oleh Admin.
     */
    public function editPassword(User $user): View|RedirectResponse
    {
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()
                ->route('admin.profile.edit')
                ->with('error', 'Untuk mengubah kata sandi akun Anda sendiri, gunakan form Ubah Kata Sandi pada halaman Profil Admin.');
        }

        $user->load('booth');

        return view('admin.users.reset-password', [
            'targetUser' => $user,
        ]);
    }

    /**
     * Menyimpan kata sandi baru (setting / reset password) untuk akun pengguna oleh Admin.
     */
    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()
                ->route('admin.profile.edit')
                ->with('error', 'Untuk mengubah kata sandi akun Anda sendiri, gunakan form Ubah Kata Sandi pada halaman Profil Admin.');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        DB::transaction(function () use ($user, $validated): void {
            $user->forceFill([
                'password' => Hash::make($validated['password']),
                'remember_token' => Str::random(60),
            ])->save();

            // Bersihkan token reset email lama bila ada agar tidak dipakai ulang
            DB::table('password_reset_tokens')
                ->where('email', $user->email)
                ->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'Kata sandi untuk akun "'.$user->name.'" ('.$user->email.') berhasil diatur ulang oleh Kepala Koperasi.'
            );
    }
}
