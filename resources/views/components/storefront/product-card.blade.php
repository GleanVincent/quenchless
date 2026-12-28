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

<article class="sf-product-card group relative flex flex-col overflow-hidden rounded-xl border border-white/10 bg-[#121215] transition-colors duration-200 hover:border-[#C9A05C]/50">
    {{-- Tombol Favorit di pojok kanan atas foto --}}
    <button type="button" data-wishlist-toggle aria-pressed="false"
        aria-label="Simpan {{ $product['name'] }} ke favorit"
        class="absolute top-2.5 right-2.5 z-20 inline-flex h-8 w-8 items-center justify-center rounded-full bg-black/65 text-white/85 backdrop-blur-xs transition-colors hover:bg-black/85 hover:text-[#DFBA78]">
        <svg class="h-4 w-4" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"
            aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
        </svg>
    </button>

    <a href="{{ $detailUrl }}" @if ($isExternalFallback) target="_blank" rel="noopener noreferrer" @endif
        class="flex flex-1 flex-col focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C9A05C]">
        {{-- Bagian Foto Bersih (tanpa shadow overlay di atas foto, persis seperti Kelola Produk) --}}
        <div class="relative aspect-[4/5] w-full overflow-hidden bg-[#0B0B0D]">
            <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}"
                class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]" loading="lazy">

            @if ($categoryLabel)
                <span class="absolute top-2.5 left-2.5 z-10 rounded-full bg-black/70 px-2.5 py-0.5 text-[10px] font-medium text-white backdrop-blur-xs sm:text-[11px]">
                    {{ $categoryLabel }}
                </span>
            @endif

            @if ($photoCount > 1)
                <span class="absolute right-2.5 bottom-2.5 z-10 inline-flex items-center gap-1 rounded-full bg-black/70 px-2 py-0.5 text-[10px] font-medium tabular-nums text-white/90 backdrop-blur-xs">
                    <svg class="h-3 w-3 text-[#DFBA78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                    </svg>
                    {{ $photoCount }}
                </span>
            @endif
        </div>

        {{-- Bagian Informasi Produk di Bawah Foto (struktur rapi seperti Kelola Produk) --}}
        <div class="flex flex-1 flex-col justify-between gap-2 p-2.5 sm:p-3.5">
            <div class="space-y-0.5">
                <div class="flex items-start justify-between gap-1.5">
                    <h3 class="line-clamp-2 text-xs font-semibold leading-snug text-[#F5F2EB] transition-colors duration-200 group-hover:text-[#DFBA78] sm:text-sm">
                        {{ $product['name'] }}
                    </h3>
                    @if ($isFeatured)
                        <span class="hidden shrink-0 rounded-full bg-[#C9A05C]/15 px-1.5 py-0.5 text-[10px] font-semibold text-[#DFBA78] sm:inline-flex">
                            Unggulan
                        </span>
                    @endif
                </div>
                <p class="line-clamp-1 text-[11px] text-[#9E9A92] sm:text-xs">
                    {{ $product['subtitle'] }}
                </p>
            </div>

            <div class="flex flex-col gap-0.5 border-t border-white/[0.08] pt-2 text-xs sm:flex-row sm:items-center sm:justify-between">
                <span class="font-semibold tabular-nums text-[#DFBA78] sm:text-sm">
                    {{ \App\Data\ProductCatalog::formatRupiah((int) $product['price']) }}
                </span>
                <span class="text-[11px] {{ $inStock ? 'text-[#9E9A92]' : 'text-amber-300' }}">
                    {{ $inStock ? 'Stok ' . (int) ($product['stock'] ?? 0) : 'Pre-Order' }}
                </span>
            </div>
        </div>
    </a>
</article>
