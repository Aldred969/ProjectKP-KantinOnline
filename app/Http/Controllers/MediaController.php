<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Menyajikan berkas foto publik produk, booth, QRIS penjual, dan bukti pembayaran secara aman.
     */
    public function show(string $path): StreamedResponse
    {
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

        if (! preg_match('/^(products|booths|qris|payment-proofs)\/[A-Za-z0-9._-]+$/', $normalizedPath)) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($normalizedPath)) {
            abort(404);
        }

        return Storage::disk('public')->response($normalizedPath, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
