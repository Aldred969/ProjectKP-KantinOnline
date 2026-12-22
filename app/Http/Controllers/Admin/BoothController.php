<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BoothController extends Controller
{
    /**
     * Menampilkan formulir pengaturan / edit profil warung untuk Kepala Koperasi UMKM (Admin).
     */
    public function edit(Booth $booth): View
    {
        $booth->load('user');

        return view('admin.booths.edit', [
            'booth' => $booth,
        ]);
    }

    /**
     * Memperbarui informasi profil warung, status buka/tutup, rekening pembayaran, QRIS, dan foto warung oleh Admin.
     */
    public function update(Request $request, Booth $booth): RedirectResponse
    {
        $booth->load('user');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1500'],
            'location' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:25'],
            'bank_account' => ['nullable', 'string', 'max:180'],
            'payment_info' => ['required', 'string', 'max:255'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'allow_cash_on_site' => ['nullable', 'boolean'],
            'is_open' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_qris' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama warung wajib diisi.',
            'description.required' => 'Deskripsi singkat warung wajib diisi.',
            'location.required' => 'Lokasi atau nomor blok warung wajib diisi.',
            'phone.required' => 'Nomor kontak warung wajib diisi.',
            'bank_account.max' => 'Nomor rekening pembayaran maksimal 180 karakter.',
            'payment_info.required' => 'Informasi metode pembayaran manual wajib diisi.',
            'delivery_fee.numeric' => 'Tarif pengantaran harus berupa angka rupiah.',
            'delivery_fee.min' => 'Tarif pengantaran minimal Rp 0.',
            'delivery_fee.max' => 'Tarif pengantaran maksimal Rp 100.000.',
            'photo.image' => 'File foto warung yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto warung harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran file foto warung maksimal 2 MB (2048 KB).',
            'qris_image.image' => 'File QR Code pembayaran harus berupa gambar.',
            'qris_image.mimes' => 'Format gambar QR Code harus JPG, JPEG, PNG, atau WEBP.',
            'qris_image.max' => 'Ukuran gambar QR Code maksimal 2 MB (2048 KB).',
        ]);

        $cleanName = trim((string) $validated['name']);
        $cleanPhone = trim((string) $validated['phone']);

        if ($booth->name !== $cleanName) {
            $baseSlug = Str::slug($cleanName) ?: 'warung-umkm';
            $slug = $baseSlug;
            $counter = 1;
            while (Booth::where('slug', $slug)->where('id', '!=', $booth->id)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }
            $booth->slug = $slug;
        }

        if ($request->boolean('remove_photo') && $booth->photo) {
            if (Storage::disk('public')->exists($booth->photo)) {
                Storage::disk('public')->delete($booth->photo);
            }
            $booth->photo = null;
        }

        if ($request->hasFile('photo')) {
            if ($booth->photo && Storage::disk('public')->exists($booth->photo)) {
                Storage::disk('public')->delete($booth->photo);
            }
            $booth->photo = $request->file('photo')->store('booths', 'public');
        }

        if ($request->boolean('remove_qris') && $booth->qris_image) {
            if (Storage::disk('public')->exists($booth->qris_image)) {
                Storage::disk('public')->delete($booth->qris_image);
            }
            $booth->qris_image = null;
        }

        if ($request->hasFile('qris_image')) {
            if ($booth->qris_image && Storage::disk('public')->exists($booth->qris_image)) {
                Storage::disk('public')->delete($booth->qris_image);
            }
            $booth->qris_image = $request->file('qris_image')->store('qris', 'public');
        }

        DB::transaction(function () use ($booth, $validated, $request, $cleanName, $cleanPhone) {
            $booth->name = $cleanName;
            $booth->description = trim((string) $validated['description']);
            $booth->location = trim((string) $validated['location']);
            $booth->phone = $cleanPhone;
            $booth->bank_account = ! empty($validated['bank_account']) ? trim((string) $validated['bank_account']) : null;
            $booth->payment_info = trim((string) $validated['payment_info']);
            if (array_key_exists('delivery_fee', $validated) && $validated['delivery_fee'] !== null) {
                $booth->delivery_fee = (float) $validated['delivery_fee'];
            }
            if ($request->has('allow_cash_on_site_present') || $request->has('allow_cash_on_site')) {
                $booth->allow_cash_on_site = $request->boolean('allow_cash_on_site');
            }
            $booth->is_open = $request->boolean('is_open');
            $booth->save();

            // Sinkronkan nomor telepon pemilik warung pada tabel users agar tetap konsisten di semua halaman
            if ($booth->user) {
                $booth->user->phone = $cleanPhone;
                $booth->user->save();
            }
        });

        return redirect()
            ->route('admin.booths.edit', $booth)
            ->with('success', 'Profil warung "'.$booth->name.'" berhasil diperbarui oleh Kepala Koperasi.');
    }
}
