<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderNotification;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Memvalidasi pilihan produk dan menyimpan draf ringkasan ke session,
     * lalu mengarahkan ke halaman Ringkasan Pesanan sebelum konfirmasi.
     */
    public function preview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booth_id' => ['required', 'integer', 'exists:booths,id'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(Order::allowedPaymentMethods())],
            'delivery_method' => ['nullable', 'string', Rule::in(Order::allowedDeliveryMethods())],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'booth_id.required' => 'Warung tujuan pemesanan tidak valid.',
            'items.required' => 'Silakan pilih minimal satu produk untuk dipesan.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in' => 'Pilihan metode pembayaran tidak valid.',
            'delivery_method.in' => 'Pilihan metode pengambilan atau pengantaran tidak valid.',
        ]);

        [$paymentMethod, $deliveryMethod] = Order::normalizePaymentAndDelivery(
            $validated['payment_method'],
            $validated['delivery_method'] ?? null
        );

        $booth = Booth::with('user')->findOrFail((int) $validated['booth_id']);

        if (! $booth->is_open) {
            return back()->with('error', 'Maaf, Warung "'.$booth->name.'" sedang tutup sehingga belum dapat menerima pesanan.');
        }

        if ($paymentMethod === Order::PAYMENT_TUNAI && ! $booth->allowsCashOnSite()) {
            return back()
                ->withInput()
                ->with('error', 'Maaf, Warung "'.$booth->name.'" sedang menonaktifkan pilihan Bayar Tunai. Silakan pilih QRIS / Transfer.');
        }

        // Saring hanya produk dengan jumlah > 0
        $requestedItems = collect($validated['items'])
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn (int $qty) => $qty > 0);

        if ($requestedItems->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Masukkan jumlah pembelian minimal 1 porsi pada produk yang ingin dipesan.');
        }

        // Ambil data produk dari database dan pastikan seluruhnya milik warung yang sama
        $products = Product::query()
            ->where('booth_id', $booth->id)
            ->whereIn('id', $requestedItems->keys()->all())
            ->get()
            ->keyBy('id');

        if ($products->count() !== $requestedItems->count()) {
            return back()
                ->withInput()
                ->with('error', 'Satu pesanan hanya dapat berisi produk yang berasal dari satu warung yang sama.');
        }

        $summaryItems = [];
        $productsSubtotal = 0.0;

        foreach ($requestedItems as $productId => $qty) {
            /** @var Product $product */
            $product = $products->get((int) $productId);

            if (! $product->is_available) {
                return back()
                    ->withInput()
                    ->with('error', 'Produk "'.$product->name.'" saat ini sedang tidak tersedia.');
            }

            if ($qty > $product->stock) {
                return back()
                    ->withInput()
                    ->with('error', 'Jumlah pembelian untuk "'.$product->name.'" ('.$qty.') melebihi stok yang tersedia ('.$product->stock.' porsi).');
            }

            // Harga satuan dan subtotal dihitung murni dari database server
            $unitPrice = (float) $product->price;
            $subtotal = $unitPrice * $qty;
            $productsSubtotal += $subtotal;

            $summaryItems[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'photo_url' => $product->photoUrl(),
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'stock' => $product->stock,
            ];
        }

        // Hitung biaya pengantaran sesuai tarif delivery masing-masing warung
        $deliveryFee = Order::resolveDeliveryFee($paymentMethod, $booth, $deliveryMethod);
        $calculatedTotal = $productsSubtotal + $deliveryFee;

        $request->session()->put('order_preview', [
            'booth_id' => $booth->id,
            'from_cart' => false,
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

    /**
     * Menampilkan halaman Ringkasan Pesanan (Checkout) sebelum pesanan disimpan ke database.
     */
    public function showPreview(Request $request): View|RedirectResponse
    {
        $preview = $request->session()->get('order_preview');

        if (! is_array($preview) || empty($preview['items'])) {
            return redirect()
                ->route('home')
                ->with('error', 'Ringkasan pesanan tidak ditemukan. Silakan pilih produk terlebih dahulu.');
        }

        $booth = Booth::with('user')->findOrFail((int) $preview['booth_id']);

        return view('pembeli.orders.checkout', [
            'booth' => $booth,
            'preview' => $preview,
        ]);
    }

    /**
     * Menyimpan pesanan beserta bukti pembayaran/transfer ke database menggunakan Database Transaction,
     * memvalidasi ulang stok dan menghitung harga + biaya delivery dari database di sisi server.
     */
    public function store(Request $request): RedirectResponse
    {
        [$rawPaymentMethod, $rawDeliveryMethod] = Order::normalizePaymentAndDelivery(
            (string) $request->input('payment_method', ''),
            $request->input('delivery_method')
        );

        $requiresProof = Order::requiresProof($rawPaymentMethod, $rawDeliveryMethod);
        $isSelfieProof = Order::requiresIdentitySelfie($rawPaymentMethod, $rawDeliveryMethod);

        $validated = $request->validate([
            'booth_id' => ['required', 'integer', 'exists:booths,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'integer', 'min:1', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(Order::allowedPaymentMethods())],
            'delivery_method' => ['nullable', 'string', Rule::in(Order::allowedDeliveryMethods())],
            'payment_proof' => [$requiresProof ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'booth_id.required' => 'Warung tujuan tidak valid.',
            'items.required' => 'Rincian produk pesanan tidak boleh kosong.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'delivery_method.in' => 'Metode pengambilan atau pengantaran tidak valid.',
            'payment_proof.required' => $isSelfieProof
                ? 'Untuk pesanan Bayar Tunai dengan Delivery, silakan unggah foto bukti diri penerima (foto selfie) terlebih dahulu sebelum mengonfirmasi pesanan.'
                : 'Silakan unggah foto/screenshot bukti pembayaran atau transfer terlebih dahulu sebelum mengonfirmasi pesanan.',
            'payment_proof.image' => $isSelfieProof
                ? 'File bukti diri penerima harus berupa foto atau gambar.'
                : 'File bukti pembayaran harus berupa gambar atau screenshot.',
            'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran gambar maksimal 2 MB (2048 KB).',
        ]);

        [$paymentMethod, $deliveryMethod] = Order::normalizePaymentAndDelivery(
            $validated['payment_method'],
            $validated['delivery_method'] ?? null
        );

        $proofDirectory = Order::requiresIdentitySelfie($paymentMethod, $deliveryMethod)
            ? 'identity-proofs'
            : 'payment-proofs';

        $paymentProofPath = $request->hasFile('payment_proof')
            ? $request->file('payment_proof')->store($proofDirectory, 'public')
            : null;

        try {
            $order = DB::transaction(function () use ($validated, $paymentMethod, $deliveryMethod, $paymentProofPath) {
                $booth = Booth::query()
                    ->lockForUpdate()
                    ->findOrFail((int) $validated['booth_id']);

                if (! $booth->is_open) {
                    throw ValidationException::withMessages([
                        'booth_id' => 'Maaf, Warung "'.$booth->name.'" baru saja tutup dan tidak dapat menerima pesanan.',
                    ]);
                }

                if ($paymentMethod === Order::PAYMENT_TUNAI && ! $booth->allowsCashOnSite()) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'Maaf, Warung "'.$booth->name.'" sedang menonaktifkan pilihan Bayar Tunai. Silakan pilih QRIS / Transfer.',
                    ]);
                }

                $requestedItems = collect($validated['items'])
                    ->map(fn ($qty) => (int) $qty)
                    ->filter(fn (int $qty) => $qty > 0);

                if ($requestedItems->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah produk yang dipesan minimal 1 porsi.',
                    ]);
                }

                $products = Product::withTrashed()
                    ->where('booth_id', $booth->id)
                    ->whereIn('id', $requestedItems->keys()->all())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($products->count() !== $requestedItems->count()) {
                    throw ValidationException::withMessages([
                        'items' => 'Seluruh produk dalam satu pesanan harus berasal dari warung yang sama.',
                    ]);
                }

                $trustedDetails = [];
                $productsSubtotal = 0.0;

                foreach ($requestedItems as $productId => $qty) {
                    /** @var Product $product */
                    $product = $products->get((int) $productId);

                    if ($product->trashed() || ! $product->is_available) {
                        throw ValidationException::withMessages([
                            'items' => 'Produk "'.$product->name.'" sudah tidak tersedia.',
                        ]);
                    }

                    if ($qty > $product->stock) {
                        throw ValidationException::withMessages([
                            'items' => 'Stok produk "'.$product->name.'" tidak mencukupi (Tersisa: '.$product->stock.' porsi).',
                        ]);
                    }

                    // Harga satuan diambil langsung dari database sebagai snapshot transaksi
                    $unitPrice = (float) $product->price;
                    $subtotal = $unitPrice * $qty;
                    $productsSubtotal += $subtotal;

                    $trustedDetails[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ];
                }

                // Hitung biaya delivery di sisi server berdasarkan tarif delivery warung yang dipilih
                $deliveryFee = Order::resolveDeliveryFee($paymentMethod, $booth, $deliveryMethod);
                $trustedTotalPrice = $productsSubtotal + $deliveryFee;

                $orderCode = $this->generateUniqueOrderCode();

                $newOrder = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => Auth::id(),
                    'booth_id' => $booth->id,
                    'delivery_fee' => $deliveryFee,
                    'total_price' => $trustedTotalPrice,
                    'status' => Order::STATUS_PESANAN,
                    'payment_method' => $paymentMethod,
                    'delivery_method' => $deliveryMethod,
                    'payment_proof' => $paymentProofPath,
                    'notes' => $validated['notes'] ?? null,
                    'ordered_at' => now(),
                ]);

                foreach ($trustedDetails as $detailItem) {
                    OrderDetail::create([
                        'order_id' => $newOrder->id,
                        'product_id' => $detailItem['product']->id,
                        'quantity' => $detailItem['quantity'],
                        'unit_price' => $detailItem['unit_price'],
                        'subtotal' => $detailItem['subtotal'],
                    ]);

                    // Kurangi stok produk secara konsisten di dalam transaksi database
                    $detailItem['product']->decrement('stock', $detailItem['quantity']);
                }

                // Hapus produk yang baru saja di-checkout dari keranjang belanja pengguna
                CartItem::where('user_id', Auth::id())
                    ->where('booth_id', $booth->id)
                    ->whereIn('product_id', $requestedItems->keys()->all())
                    ->delete();

                return $newOrder;
            });
        } catch (ValidationException $e) {
            if ($paymentProofPath && Storage::disk('public')->exists($paymentProofPath)) {
                Storage::disk('public')->delete($paymentProofPath);
            }

            return redirect()
                ->route('pembeli.cart.index')
                ->withErrors($e->errors())
                ->with('error', collect($e->errors())->flatten()->first() ?? 'Gagal memproses pesanan.');
        }

        // Kirim notifikasi interaktif pesanan baru ke dashboard Penjual dan Pembeli
        OrderNotification::notifyOrderCreated($order);

        $request->session()->forget('order_preview');

        if ($order->usesIdentityProof()) {
            $successMessage = 'Pesanan berhasil dibuat dengan kode '.$order->order_code.' beserta foto bukti diri penerima Anda. Siapkan pembayaran tunai saat pesanan diantarkan.';
        } elseif ($paymentProofPath) {
            $successMessage = 'Pesanan berhasil dibuat dengan kode '.$order->order_code.' beserta bukti pembayaran Anda!';
        } else {
            $successMessage = 'Pesanan berhasil dibuat dengan kode '.$order->order_code.'. Silakan bayar tunai langsung di kasir warung saat pesanan siap diambil.';
        }

        return redirect()
            ->route('pembeli.orders.show', $order)
            ->with('success', $successMessage);
    }

    /**
     * Menampilkan halaman Pesanan Saya (seluruh riwayat pesanan milik pembeli yang sedang login).
     */
    public function index(Request $request): View
    {
        $statusFilter = trim((string) $request->query('status', ''));

        $ordersQuery = Order::query()
            ->with(['booth', 'details.product', 'ratings'])
            ->where('user_id', Auth::id());

        if (in_array($statusFilter, [Order::STATUS_PESANAN, Order::STATUS_DIPROSES, Order::STATUS_SIAP], true)) {
            $ordersQuery->where('status', $statusFilter);
        }

        $orders = $ordersQuery
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('pembeli.orders.index', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Menampilkan detail pesanan milik pembeli beserta fitur pemberian rating produk.
     */
    public function show(Order $order): View
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak melihat detail pesanan milik pembeli lain.');
        }

        $order->load([
            'booth.user',
            'details.product' => fn ($query) => $query->withTrashed(),
            'ratings' => function ($query) {
                $query->where('user_id', Auth::id());
            },
        ]);

        $ratingsByProduct = $order->ratings->keyBy('product_id');

        return view('pembeli.orders.show', [
            'order' => $order,
            'ratingsByProduct' => $ratingsByProduct,
        ]);
    }

    /**
     * Menghasilkan kode pesanan unik dengan format INV-YYYYMMDD-XXXX.
     */
    protected function generateUniqueOrderCode(): string
    {
        do {
            $code = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
