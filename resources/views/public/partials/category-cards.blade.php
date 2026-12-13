@php
    $interactiveMode = $interactiveMode ?? false;
    $currentSelected = $selectedCategory ?? '';
@endphp

<div class="row row-cols-2 row-cols-sm-4 g-3" role="navigation" aria-label="Kategori Menu Kantin">
    @foreach ($categories as $cat)
        @php
            $isActiveCategory = $currentSelected === $cat->slug;
            $cardHref = route('categories.show', $cat->slug);
        @endphp
        <div class="col">
            <a
                href="{{ $cardHref }}"
                class="kantin-cat-card {{ $isActiveCategory ? 'is-active' : '' }}"
                data-category-card="true"
                data-category-slug="{{ $cat->slug }}"
                data-category-name="{{ $cat->name }}"
                aria-current="{{ $isActiveCategory ? 'page' : 'false' }}"
            >
                <span class="kantin-cat-card-icon" aria-hidden="true">
                    @if ($cat->slug === 'makanan-berat')
                        <!-- Ikon Makanan Berat: Mangkuk Nasi & Lauk Hangat -->
                        <svg width="46" height="46" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 34C14 23 22 17 32 17C42 17 50 23 50 34H14Z" fill="#FEF3C7" stroke="#1B365D" stroke-width="2.5"/>
                            <ellipse cx="26" cy="27" rx="5.5" ry="4" fill="#D97706"/>
                            <ellipse cx="38" cy="28" rx="6" ry="4" fill="#B45309"/>
                            <circle cx="32" cy="23" r="3" fill="#157347"/>
                            <path d="M10 34H54C53 45 44 52 32 52C20 52 11 45 10 34Z" fill="#1B365D"/>
                            <rect x="22" y="51" width="20" height="4" rx="2" fill="#D97706"/>
                            <path d="M24 12C24 9.5 26 9.5 26 7" stroke="#94A3B8" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M32 11C32 8.5 34 8.5 34 6" stroke="#94A3B8" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M40 12C40 9.5 42 9.5 42 7" stroke="#94A3B8" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    @elseif ($cat->slug === 'makanan-ringan')
                        <!-- Ikon Makanan Ringan: Kudapan & Jajanan Kantin -->
                        <svg width="46" height="46" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="12" y="28" width="40" height="16" rx="8" fill="#F59E0B" stroke="#1B365D" stroke-width="2.5"/>
                            <path d="M18 36H46" stroke="#FEF3C7" stroke-width="3" stroke-linecap="round" stroke-dasharray="4 6"/>
                            <path d="M20 28C20 20 25 16 32 16C39 16 44 20 44 28H20Z" fill="#FEF3C7" stroke="#1B365D" stroke-width="2.5"/>
                            <circle cx="32" cy="14" r="4" fill="#B45309"/>
                            <path d="M10 46H54C52 50 44 52 32 52C20 52 12 50 10 46Z" fill="#1B365D"/>
                        </svg>
                    @elseif ($cat->slug === 'minuman')
                        <!-- Ikon Minuman: Gelas Minuman Dingin & Sedotan -->
                        <svg width="46" height="46" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36 10L44 10L38 24" stroke="#157347" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M19 22H45L41 53C40.7 54.8 39.2 56 37.4 56H26.6C24.8 56 23.3 54.8 23 53L19 22Z" fill="#FEF3C7" stroke="#1B365D" stroke-width="2.5"/>
                            <path d="M21 31H43L40.5 51.5C40.3 53 39 54 37.5 54H26.5C25 54 23.7 53 23.5 51.5L21 31Z" fill="#D97706"/>
                            <rect x="26" y="35" width="6" height="6" rx="1.5" fill="#FEF3C7" opacity="0.85"/>
                            <rect x="33" y="42" width="5" height="5" rx="1.5" fill="#FEF3C7" opacity="0.85"/>
                            <rect x="16" y="18" width="32" height="5" rx="2.5" fill="#1B365D"/>
                        </svg>
                    @else
                        <!-- Ikon Default Kategori -->
                        <svg width="46" height="46" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="12" y="14" width="40" height="36" rx="8" fill="#1B365D"/>
                            <circle cx="24" cy="32" r="3.5" fill="#FEF3C7"/>
                            <circle cx="32" cy="32" r="3.5" fill="#FEF3C7"/>
                            <circle cx="40" cy="32" r="3.5" fill="#FEF3C7"/>
                        </svg>
                    @endif
                </span>
                <span class="kantin-cat-card-title">{{ $cat->name }}</span>
                <span class="kantin-cat-card-count">{{ $cat->products_count }} menu</span>
            </a>
        </div>
    @endforeach

    <!-- Card Terpisah: Semua Menu -->
    @php
        $isAllSelected = $interactiveMode && $currentSelected === '';
    @endphp
    <div class="col">
        <a
            href="{{ route('products.search') }}"
            class="kantin-cat-card {{ $isAllSelected ? 'is-active' : '' }}"
            data-category-card="true"
            data-category-slug=""
            data-category-name="Semua Menu Kantin"
            aria-current="{{ $isAllSelected ? 'page' : 'false' }}"
        >
            <span class="kantin-cat-card-icon" aria-hidden="true">
                <svg width="46" height="46" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="10" y="16" width="44" height="32" rx="7" fill="#64748B"/>
                    <circle cx="22" cy="32" r="3.5" fill="#FFFFFF"/>
                    <circle cx="32" cy="32" r="3.5" fill="#FFFFFF"/>
                    <circle cx="42" cy="32" r="3.5" fill="#FFFFFF"/>
                </svg>
            </span>
            <span class="kantin-cat-card-title">Semua Menu</span>
            <span class="kantin-cat-card-count">{{ $categories->sum('products_count') }} menu</span>
        </a>
    </div>
</div>
