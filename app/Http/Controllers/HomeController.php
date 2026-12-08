<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman Beranda / Index:
     * Menampilkan Produk Unggulan (Skor Berbobot), Daftar Booth, Pencarian, Filter Kategori, dan Katalog Produk.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $boothSlug = trim((string) $request->query('booth', ''));

        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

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
            ->take(4)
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

        $products = $productsQuery
            ->orderByDesc('is_available')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('public.index', [
            'categories' => $categories,
            'booths' => $booths,
            'featuredProducts' => $featuredProducts,
            'products' => $products,
            'search' => $search,
            'selectedCategory' => $categorySlug,
            'selectedBooth' => $boothSlug,
            'globalAverageRating' => $globalAverageRating,
            'minWeightVotes' => $minWeightVotes,
        ]);
    }

    /**
     * Halaman Daftar Seluruh Booth UMKM.
     */
    public function booths(Request $request): View
    {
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
