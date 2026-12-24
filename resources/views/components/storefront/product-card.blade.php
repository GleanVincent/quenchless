@props([
    'product',
])

@php
    $detailUrl = \Illuminate\Support\Facades\Route::has('products.show')
        ? route('products.show', $product['slug'])
        : \App\Data\ProductCatalog::whatsappUrl('Halo Quenchless Music, saya tertarik dengan ' . $product['name'] . ' (' . \App\Data\ProductCatalog::formatRupiah((int) $product['price']) . ').');
    $isExternalFallback = !\Illuminate\Support\Facades\Route::has('products.show');
    $categoryLabel = $product['category_label'] ?? null;
    $isFeatured = (bool) ($product['featured'] ?? false);
    $inStock = (int) ($product['stock'] ?? 1) > 0;
    $photoCount = count((array) ($product['gallery_urls'] ?? []));
@endphp

<article class="sf-card sf-product-card group relative flex flex-col overflow-hidden rounded-2xl bg-[#121215] p-3 transition duration-300">
    {{-- Tombol Favorit / Wishlist dengan latar kaca gelap agar tetap jelas di atas foto terang --}}
    <button type="button" data-wishlist-toggle aria-pressed="false"
        aria-label="Simpan {{ $product['name'] }} ke favorit"
        class="absolute top-4 right-4 z-10 inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-[#0E0E10]/70 text-white/80 backdrop-blur-xs transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]">
        <svg class="h-4 w-4" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"
            aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
        </svg>
    </button>

    <a href="{{ $detailUrl }}" @if ($isExternalFallback) target="_blank" rel="noopener noreferrer" @endif
        class="flex flex-1 flex-col">
        <div class="relative mb-3.5 aspect-[4/4.3] overflow-hidden rounded-xl bg-[#0B0B0D]">
            <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}"
                class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-105" loading="lazy">

            {{-- Gradasi halus di bawah foto agar menyatu dengan kartu --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#0B0B0D]/70 via-[#0B0B0D]/15 to-transparent" aria-hidden="true"></div>

            {{-- Badge Kategori / Unggulan --}}
            @if ($categoryLabel)
                <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1 rounded-full border border-white/10 bg-[#0E0E10]/75 px-2.5 py-0.5 text-[10px] font-medium tracking-[0.08em] uppercase text-white/85 backdrop-blur-xs">
                    @if ($isFeatured)
                        <span class="h-1.5 w-1.5 rounded-full bg-[#DFBA78]" aria-hidden="true"></span>
                    @endif
                    {{ $categoryLabel }}
                </span>
            @endif

            @if (!$inStock)
                <span class="absolute bottom-2.5 left-2.5 inline-flex items-center rounded-full border border-amber-400/35 bg-[#0E0E10]/85 px-2.5 py-0.5 text-[10px] font-medium text-amber-200 backdrop-blur-xs">
                    Pre-Order
                </span>
            @endif

            @if ($photoCount > 1)
                <span class="absolute right-2.5 bottom-2.5 inline-flex items-center gap-1 rounded-full border border-white/10 bg-[#0E0E10]/80 px-2 py-0.5 text-[10px] font-semibold text-white/85 backdrop-blur-xs">
                    <svg class="h-3 w-3 text-[#DFBA78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                    </svg>
                    {{ $photoCount }}
                </span>
            @endif
        </div>

        <div class="flex flex-1 flex-col justify-between gap-2.5 px-1 pb-1">
            <div class="space-y-1">
                <h3 class="text-base font-medium leading-snug text-white transition group-hover:text-[#DFBA78]">
                    {{ $product['name'] }}
                </h3>
                <p class="line-clamp-1 text-sm text-[#9C9992]">
                    {{ $product['subtitle'] }}
                </p>
            </div>

            <div class="flex items-center justify-between gap-2 border-t border-white/[0.07] pt-2.5">
                <p class="text-base font-semibold tracking-tight text-[#DFBA78]">
                    {{ \App\Data\ProductCatalog::formatRupiah((int) $product['price']) }}
                </p>
                <span class="hidden items-center gap-1 text-xs font-medium text-white/45 transition group-hover:translate-x-0.5 group-hover:text-[#DFBA78] sm:inline-flex" aria-hidden="true">
                    Detail &rarr;
                </span>
            </div>
        </div>
    </a>
</article>
