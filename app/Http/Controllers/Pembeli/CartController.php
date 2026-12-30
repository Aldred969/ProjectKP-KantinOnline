<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Menampilkan halaman Keranjang Belanja yang dikelompokkan per Warung
     * agar pembeli dapat memilah produk sebelum melanjutkan ke pembayaran/checkout.
     */
    public function index(): View
    {
        $cartItems = CartItem::query()
            ->with(['booth.user', 'product.category'])
            ->where('user_id', Auth::id())
            ->orderByDesc('updated_at')
            ->get()
            ->filter(fn (CartItem $item) => $item->product !== null && $item->booth !== null)
            ->values();

        $groupedCarts = $cartItems
            ->groupBy('booth_id')
            ->map(function ($items) {
                /** @var Booth $booth */
                $booth = $items->first()->booth;

                return [
                    'booth' => $booth,
                    'items' => $items->values(),
                    'subtotal' => $items->sum(fn (CartItem $item) => $item->subtotal()),
                    'total_qty' => (int) $items->sum('quantity'),
                ];
            })
            ->values();

        return view('pembeli.cart.index', [
            'groupedCarts' => $groupedCarts,
            'totalItemsCount' => (int) $cartItems->sum('quantity'),
        ]);
    }

    /**
     * Menambahkan produk ke keranjang belanja pembeli dengan validasi stok di sisi server.
     */
    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'redirect_to' => ['nullable', 'in:back,cart'],
        ], [
            'product_id.required' => 'Produk yang dipilih tidak valid.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'quantity.min' => 'Jumlah produk minimal 1 porsi.',
        ]);

        $qtyToAdd = (int) ($validated['quantity'] ?? 1);
        $product = Product::with('booth')->findOrFail((int) $validated['product_id']);

        if (! $product->booth || ! $product->booth->is_open) {
            return back()->with('error', 'Maaf, warung "'.($product->booth->name ?? 'terkait').'" sedang tutup sehingga produk belum dapat ditambahkan ke keranjang.');
        }

        if (! $product->is_available || $product->stock < 1) {
            return back()->with('error', 'Maaf, produk "'.$product->name.'" sedang habis atau tidak tersedia.');
        }

        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existing ? (int) $existing->quantity : 0) + $qtyToAdd;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Jumlah di keranjang untuk "'.$product->name.'" melebihi stok tersedia (maksimal '.$product->stock.' porsi).');
        }

        CartItem::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ],
            [
                'booth_id' => $product->booth_id,
                'quantity' => $newQty,
            ]
        );

        if (($validated['redirect_to'] ?? 'back') === 'cart') {
            return redirect()
                ->route('pembeli.cart.index')
                ->with('success', '"'.$product->name.'" ('.$qtyToAdd.' porsi) berhasil ditambahkan ke keranjang belanja.');
        }

        return back()->with('success', '"'.$product->name.'" ('.$qtyToAdd.' porsi) ditambahkan ke keranjang belanja Anda. Buka menu Keranjang untuk memilih item dan lanjut ke pembayaran.');
    }

    /**
     * Memperbarui jumlah item pada keranjang belanja milik pembeli yang sedang login.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ((int) $cartItem->user_id !== (int) Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengubah keranjang milik pengguna lain.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:1000'],
        ]);

        $newQty = (int) $validated['quantity'];

        if ($newQty === 0) {
            $productName = $cartItem->product?->name ?? 'Produk';
            $cartItem->delete();

            return redirect()
                ->route('pembeli.cart.index')
                ->with('success', '"'.$productName.'" dihapus dari keranjang belanja.');
        }

        $product = $cartItem->product;
        if (! $product || ! $product->is_available || $newQty > $product->stock) {
            $maxStock = $product?->stock ?? 0;

            return redirect()
                ->route('pembeli.cart.index')
                ->with('error', 'Jumlah melebihi stok tersedia untuk "'.($product->name ?? 'produk ini').'" (Stok tersisa: '.$maxStock.' porsi).');
        }

        $cartItem->quantity = $newQty;
        $cartItem->save();

        return redirect()
            ->route('pembeli.cart.index')
            ->with('success', 'Jumlah "'.$product->name.'" diperbarui menjadi '.$newQty.' porsi.');
    }

    /**
     * Menghapus satu item dari keranjang belanja milik pembeli.
     */
    public function destroy(CartItem $cartItem): RedirectResponse
    {
        if ((int) $cartItem->user_id !== (int) Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak menghapus item keranjang milik pengguna lain.');
        }

        $productName = $cartItem->product?->name ?? 'Produk';
        $cartItem->delete();

        return redirect()
            ->route('pembeli.cart.index')
            ->with('success', '"'.$productName.'" berhasil dihapus dari keranjang belanja.');
    }

    /**
     * Memproses item yang dicentang/dipilih dari 1 warung di Keranjang menuju halaman Ringkasan & Pembayaran.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booth_id' => ['required', 'integer', 'exists:booths,id'],
            'cart_item_ids' => ['required', 'array', 'min:1'],
            'cart_item_ids.*' => ['required', 'integer'],
            'payment_method' => ['required', 'string', Rule::in(Order::allowedPaymentMethods())],
            'delivery_method' => ['nullable', 'string', Rule::in(Order::allowedDeliveryMethods())],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'booth_id.required' => 'Warung tujuan checkout tidak valid.',
            'cart_item_ids.required' => 'Silakan centang minimal satu produk pada warung ini sebelum lanjut ke pembayaran.',
            'cart_item_ids.min' => 'Silakan centang minimal satu produk sebelum lanjut ke pembayaran.',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Pilihan metode pembayaran tidak valid.',
            'delivery_method.in' => 'Pilihan metode pengambilan atau pengantaran tidak valid.',
        ]);

        [$paymentMethod, $deliveryMethod] = Order::normalizePaymentAndDelivery(
            $validated['payment_method'],
            $validated['delivery_method'] ?? null
        );

        $booth = Booth::with('user')->findOrFail((int) $validated['booth_id']);

        if (! $booth->is_open) {
            return redirect()
                ->route('pembeli.cart.index')
                ->with('error', 'Maaf, Warung "'.$booth->name.'" sedang tutup sehingga belum dapat menerima pesanan.');
        }

        if ($paymentMethod === Order::PAYMENT_TUNAI && ! $booth->allowsCashOnSite()) {
            return redirect()
                ->route('pembeli.cart.index')
                ->with('error', 'Maaf, Warung "'.$booth->name.'" sedang menonaktifkan pilihan Bayar Tunai. Silakan pilih QRIS / Transfer.');
        }

        $selectedCartItems = CartItem::query()
            ->with('product')
            ->where('user_id', Auth::id())
            ->where('booth_id', $booth->id)
            ->whereIn('id', $validated['cart_item_ids'])
            ->get();

        if ($selectedCartItems->isEmpty()) {
            return redirect()
                ->route('pembeli.cart.index')
                ->with('error', 'Item yang dipilih tidak ditemukan pada keranjang Anda.');
        }

        $summaryItems = [];
        $productsSubtotal = 0.0;

        foreach ($selectedCartItems as $cartItem) {
            $product = $cartItem->product;

            if (! $product || ! $product->is_available) {
                return redirect()
                    ->route('pembeli.cart.index')
                    ->with('error', 'Produk "'.($product->name ?? 'terpilih').'" saat ini tidak tersedia. Silakan hapus atau batalkan centang produk tersebut.');
            }

            if ($cartItem->quantity > $product->stock) {
                return redirect()
                    ->route('pembeli.cart.index')
                    ->with('error', 'Stok untuk "'.$product->name.'" tidak mencukupi (Tersisa '.$product->stock.' porsi). Silakan kurangi jumlahnya terlebih dahulu.');
            }

            $unitPrice = (float) $product->price;
            $subtotal = $unitPrice * (int) $cartItem->quantity;
            $productsSubtotal += $subtotal;

            $summaryItems[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'photo_url' => $product->photoUrl(),
                'quantity' => (int) $cartItem->quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'stock' => $product->stock,
            ];
        }

        $deliveryFee = Order::resolveDeliveryFee($paymentMethod, $booth, $deliveryMethod);
        $calculatedTotal = $productsSubtotal + $deliveryFee;

        $request->session()->put('order_preview', [
            'booth_id' => $booth->id,
            'from_cart' => true,
            'cart_item_ids' => $selectedCartItems->pluck('id')->all(),
            'payment_method' => $paymentMethod,
            'delivery_method' => $deliveryMethod,
            'notes' => $validated['notes'] ?? null,
            'items' => $summaryItems,
            'subtotal_products' => $productsSubtotal,
            'delivery_fee' => $deliveryFee,
            'total_price' => $calculatedTotal,
        ]);

        return redirect()->route('pembeli.orders.preview.show');
    }
}
