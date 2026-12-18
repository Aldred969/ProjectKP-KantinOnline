<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Menyimpan rating (1-5 bintang) dan ulasan pembeli terhadap produk pada pesanan yang telah Siap.
     */
    public function store(Request $request, Order $order, Product $product): RedirectResponse
    {
        // 1. Pastikan pengguna yang login adalah pembeli pemilik pesanan tersebut
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Akses ditolak. Anda bukan pemilik pesanan ini.');
        }

        // 2. Pastikan pesanan telah memenuhi ketentuan penyelesaian (berstatus Siap)
        if (! $order->isCompletedForRating()) {
            return back()->with(
                'error',
                'Rating hanya dapat diberikan setelah pesanan berstatus "Siap". Status pesanan saat ini: ' . $order->statusLabel() . '.'
            );
        }

        // 3. Pastikan produk benar-benar merupakan bagian dari detail pesanan tersebut
        $purchasedInOrder = $order->details()
            ->where('product_id', $product->id)
            ->exists();

        if (! $purchasedInOrder) {
            abort(403, 'Akses ditolak. Produk ini tidak terdapat di dalam rincian pesanan Anda.');
        }

        // 4. Batasi agar pembeli tidak dapat memberikan rating berulang pada produk & pesanan yang sama
        $alreadyRated = Rating::query()
            ->where('order_id', $order->id)
            ->where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyRated) {
            return back()->with(
                'error',
                'Anda sudah pernah memberikan penilaian untuk produk "' . $product->name . '" pada pesanan ini.'
            );
        }

        // 5. Validasi skala rating 1 sampai 5 bintang dan komentar ulasan
        $validated = $request->validate([
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'stars.required' => 'Silakan pilih nilai rating bintang (1 sampai 5).',
            'stars.integer' => 'Nilai rating harus berupa angka bulat.',
            'stars.min' => 'Nilai rating minimal 1 bintang.',
            'stars.max' => 'Nilai rating maksimal 5 bintang.',
            'comment.max' => 'Komentar ulasan maksimal 1000 karakter.',
        ]);

        $rating = Rating::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'stars' => (int) $validated['stars'],
            'comment' => $validated['comment'] ? trim($validated['comment']) : null,
        ]);

        // Kirim notifikasi pemberian rating & ulasan kepada Penjual pemilik warung
        OrderNotification::notifyRatingReceived($rating);

        return redirect()
            ->route('pembeli.orders.show', $order)
            ->with('success', 'Terima kasih! Rating ' . $validated['stars'] . ' bintang untuk "' . $product->name . '" berhasil disimpan.');
    }
}
