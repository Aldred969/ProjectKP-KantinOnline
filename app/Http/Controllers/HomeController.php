<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman Beranda / Index:
     * Menampilkan Hero Pencarian & Kartu Kategori Terpisah, Produk Unggulan (Skor Berbobot), Katalog Produk, dan Daftar Booth.
     * Penjual diarahkan langsung ke Dashboard Penjual agar berfokus pada pengelolaan booth/outlet-nya.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isPenjual()) {
            return redirect()->route('penjual.dashboard');
        }

        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $boothSlug = trim((string) $request->query('booth', ''));
        $budget = trim((string) $request->query('budget', ''));

        $categories = $this->getOrderedCategories();

        $booths = Booth::query()
            ->with('user')
            ->withCount('products')
            ->orderByDesc('is_open')
            ->orderBy('name')
            ->get();

        // Perhitungan Produk Unggulan dengan metode Skor Berbobot (Bayesian Weighted Rating)
        // Rumus: Skor = (v / (v + m)) * R + (m / (v + m)) * C
        $globalAverageRating = (float) (Rating::query()->avg('stars') ?? 4.0);
        $minWeightVotes = 3;

        $featuredCandidates = Product::query()
            ->with(['booth.user', 'category'])
            ->withRatingStats()
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->whereHas('booth', function ($query) {
                $query->where('is_open', true);
            })
            ->has('ratings')
            ->get();

        $featuredProducts = $featuredCandidates
            ->filter(function (Product $product) {
                return (float) $product->ratings_avg_stars >= 3.5 && (int) $product->ratings_count >= 1;
            })
            ->map(function (Product $product) use ($globalAverageRating, $minWeightVotes) {
                $r = (float) $product->ratings_avg_stars;
                $v = (int) $product->ratings_count;
                $m = $minWeightVotes;
                $c = $globalAverageRating;

                $product->weighted_score = (($v / ($v + $m)) * $r) + (($m / ($v + $m)) * $c);

                return $product;
            })
            ->sortByDesc(function (Product $product) {
                return sprintf('%08.4f_%06d', $product->weighted_score, $product->ratings_count);
            })
            ->take(5)
            ->values();

        // Query Katalog Produk dengan Pencarian dan Filter
        $productsQuery = Product::query()
            ->with(['booth.user', 'category'])
            ->withRatingStats();

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('booth', function ($boothQuery) use ($search) {
                        $boothQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($categorySlug !== '') {
            $productsQuery->whereHas('category', function ($catQuery) use ($categorySlug) {
                $catQuery->where('slug', $categorySlug);
            });
        }

        if ($boothSlug !== '') {
            $productsQuery->whereHas('booth', function ($bQuery) use ($boothSlug) {
                $bQuery->where('slug', $boothSlug);
            });
        }

        if ($budget === 'under_15k') {
            $productsQuery->where('price', '<=', 15000);
        } elseif ($budget === '15k_25k') {
            $productsQuery->whereBetween('price', [15000, 25000]);
        } elseif ($budget === 'above_25k') {
            $productsQuery->where('price', '>', 25000);
        }

        $allFilteredProducts = $productsQuery
            ->orderByDesc('is_available')
            ->latest()
            ->get();

        // Kelompokkan produk ke dalam blok terpisah per kategori (Makanan Berat, Makanan Ringan, Minuman)
        $catalogShelves = $categories->map(function (Category $cat) use ($allFilteredProducts) {
            $items = $allFilteredProducts->where('category_id', $cat->id)->values();

            return [
                'category' => $cat,
                'products' => $items,
                'total' => $items->count(),
            ];
        })->values();

        // Deteksi otomatis gambar background hero jika tersedia di public/images/hero-kantin.(jpg|jpeg|png|webp)
        $heroBgUrl = null;
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $relativePath = 'images/hero-kantin.' . $ext;
            if (is_file(public_path($relativePath))) {
                $heroBgUrl = asset($relativePath);
                break;
            }
        }

        return view('public.index', [
            'categories' => $categories,
            'booths' => $booths,
            'featuredProducts' => $featuredProducts,
            'catalogShelves' => $catalogShelves,
            'totalCatalogProducts' => $allFilteredProducts->count(),
            'heroBgUrl' => $heroBgUrl,
            'search' => $search,
            'selectedCategory' => $categorySlug,
            'selectedBooth' => $boothSlug,
            'selectedBudget' => $budget,
            'globalAverageRating' => $globalAverageRating,
            'minWeightVotes' => $minWeightVotes,
        ]);
    }

    /**
     * Halaman Pencarian & Filter Produk Interaktif (/search).
     */
    public function search(Request $request): View|RedirectResponse|JsonResponse
    {
        if (Auth::check() && Auth::user()->isPenjual()) {
            return redirect()->route('penjual.dashboard');
        }

        return $this->renderCategorySearch($request);
    }

    /**
     * Halaman Khusus Produk per Kategori (/kategori/{slug}).
     */
    public function searchByCategory(Request $request, string $slug): View|RedirectResponse|JsonResponse
    {
        if (Auth::check() && Auth::user()->isPenjual()) {
            return redirect()->route('penjual.dashboard');
        }

        $category = Category::where('slug', $slug)->firstOrFail();

        return $this->renderCategorySearch($request, $category->slug);
    }

    /**
     * Logika bersama untuk halaman pencarian kategori interaktif (mendukung render penuh maupun AJAX/JSON).
     */
    protected function renderCategorySearch(Request $request, ?string $forcedCategorySlug = null): View|JsonResponse
    {
        $categories = $this->getOrderedCategories();

        $booths = Booth::query()
            ->with('user')
            ->withCount('products')
            ->orderByDesc('is_open')
            ->orderBy('name')
            ->get();

        $search = trim((string) $request->query('q', ''));
        $categorySlug = $forcedCategorySlug ?? trim((string) $request->query('category', ''));
        $boothSlug = trim((string) $request->query('booth', ''));
        $sort = trim((string) $request->query('sort', 'popular'));

        // Pemetaan rentang harga (mendukung preset budget dari Beranda maupun min_price/max_price langsung)
        $minPriceRaw = trim((string) $request->query('min_price', ''));
        $maxPriceRaw = trim((string) $request->query('max_price', ''));
        $budgetPreset = trim((string) $request->query('budget', ''));

        if ($minPriceRaw === '' && $maxPriceRaw === '' && $budgetPreset !== '') {
            if ($budgetPreset === 'under_15k') {
                $maxPriceRaw = '15000';
            } elseif ($budgetPreset === '15k_25k') {
                $minPriceRaw = '15000';
                $maxPriceRaw = '25000';
            } elseif ($budgetPreset === 'above_25k') {
                $minPriceRaw = '25000';
            }
        }

        $minPrice = ($minPriceRaw !== '' && is_numeric($minPriceRaw) && (int) $minPriceRaw >= 0) ? (int) $minPriceRaw : null;
        $maxPrice = ($maxPriceRaw !== '' && is_numeric($maxPriceRaw) && (int) $maxPriceRaw > 0) ? (int) $maxPriceRaw : null;

        if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }

        if (! in_array($sort, ['popular', 'newest', 'price_asc', 'price_desc'], true)) {
            $sort = 'popular';
        }

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $productsQuery = Product::query()
            ->with(['booth.user', 'category'])
            ->withRatingStats();

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('booth', function ($boothQuery) use ($search) {
                        $boothQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('location', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($activeCategory) {
            $productsQuery->where('category_id', $activeCategory->id);
        }

        if ($boothSlug !== '') {
            $productsQuery->whereHas('booth', function ($bQuery) use ($boothSlug) {
                $bQuery->where('slug', $boothSlug);
            });
        }

        if ($minPrice !== null) {
            $productsQuery->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $productsQuery->where('price', '<=', $maxPrice);
        }

        // Urutan tampilan produk berdasarkan pilihan pengguna
        if ($sort === 'price_asc') {
            $productsQuery->orderBy('price')->latest();
        } elseif ($sort === 'price_desc') {
            $productsQuery->orderByDesc('price')->latest();
        } elseif ($sort === 'newest') {
            $productsQuery->latest();
        } else {
            // Popularitas: utamakan produk tersedia, rata-rata rating tertinggi, dan jumlah ulasan terbanyak
            $productsQuery
                ->orderByDesc('is_available')
                ->orderByDesc('ratings_avg_stars')
                ->orderByDesc('ratings_count')
                ->latest();
        }

        $products = $productsQuery
            ->paginate(9)
            ->appends(array_filter([
                'q' => $search !== '' ? $search : null,
                'category' => $activeCategory && $forcedCategorySlug === null ? $activeCategory->slug : null,
                'booth' => $boothSlug !== '' ? $boothSlug : null,
                'min_price' => $minPrice !== null ? (string) $minPrice : null,
                'max_price' => $maxPrice !== null ? (string) $maxPrice : null,
                'sort' => $sort !== 'popular' ? $sort : null,
            ]));

        $viewData = [
            'categories' => $categories,
            'booths' => $booths,
            'products' => $products,
            'activeCategory' => $activeCategory,
            'selectedCategory' => $activeCategory ? $activeCategory->slug : '',
            'search' => $search,
            'selectedBooth' => $boothSlug,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort,
        ];

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('public.partials.search-results', $viewData)->render(),
                'total' => $products->total(),
                'category_name' => $activeCategory ? $activeCategory->name : 'Semua Menu Kantin',
                'category_slug' => $activeCategory ? $activeCategory->slug : '',
            ]);
        }

        return view('public.search', $viewData);
    }

    /**
     * Mengambil daftar kategori terurut konsisten (Makanan Berat, Makanan Ringan, Minuman).
     */
    protected function getOrderedCategories(): Collection
    {
        $categoryPriority = [
            'makanan-berat' => 1,
            'makanan-ringan' => 2,
            'minuman' => 3,
        ];

        return Category::query()
            ->withCount('products')
            ->get()
            ->sortBy(fn (Category $cat) => sprintf('%02d_%s', $categoryPriority[$cat->slug] ?? 99, $cat->name))
            ->values();
    }

    /**
     * Halaman Daftar Seluruh Booth UMKM.
     * Penjual diarahkan langsung ke Dashboard Penjual agar berfokus pada pengelolaan booth/outlet-nya.
     */
    public function booths(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isPenjual()) {
            return redirect()->route('penjual.dashboard');
        }

        $search = trim((string) $request->query('q', ''));

        $boothsQuery = Booth::query()
            ->with('user')
            ->withCount('products');

        if ($search !== '') {
            $boothsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%');
            });
        }

        $booths = $boothsQuery
            ->orderByDesc('is_open')
            ->orderBy('name')
            ->get();

        return view('public.booths', [
            'booths' => $booths,
            'search' => $search,
        ]);
    }

    /**
     * Halaman Detail Booth beserta seluruh produk yang dijual oleh booth tersebut.
     */
    public function showBooth(string $slug): View
    {
        $booth = Booth::query()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        $products = Product::query()
            ->with(['category', 'booth'])
            ->withRatingStats()
            ->where('booth_id', $booth->id)
            ->orderByDesc('is_available')
            ->orderBy('name')
            ->get();

        return view('public.booth-detail', [
            'booth' => $booth,
            'products' => $products,
        ]);
    }

    /**
     * Halaman Detail Produk beserta rata-rata rating, ulasan pembeli, dan form pemesanan.
     */
    public function showProduct(string $slug): View
    {
        $product = Product::query()
            ->with([
                'booth.user',
                'category',
                'ratings' => function ($query) {
                    $query->with('user')->latest();
                },
            ])
            ->withRatingStats()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherBoothProducts = Product::query()
            ->with('category')
            ->withRatingStats()
            ->where('booth_id', $product->booth_id)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('public.product-detail', [
            'product' => $product,
            'otherBoothProducts' => $otherBoothProducts,
        ]);
    }
}
