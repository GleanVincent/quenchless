@props([
    'product',
])

@php
    $detailUrl = \Illuminate\Support\Facades\Route::has('products.show')
        ? route('products.show', $product['slug'])
        : \App\Data\ProductCatalog::whatsappUrl('Halo Quenchless Music, saya tertarik dengan ' . $product['name'] . ' (' . \App\Data\ProductCatalog::formatRupiah((int) $product['price']) . ').');
    $isExternalFallback = !\Illuminate\Support\Facades\Route::has('products.show');
@endphp

<article class="sf-card sf-product-card group relative flex flex-col rounded-xl bg-[#121215] p-3.5">
    <!-- Tombol Favorit / Wishlist Polos -->
    <button
        type="button"
        data-wishlist-toggle
        aria-pressed="false"
        aria-label="Simpan {{ $product['name'] }} ke favorit"
        class="absolute top-5 right-5 z-10 inline-flex h-8 w-8 items-center justify-center rounded-full text-white/75 transition hover:text-[#C9A05C]"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" fill="none" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
        </svg>
    </button>

    <a
        href="{{ $detailUrl }}"
        @if ($isExternalFallback) target="_blank" rel="noopener noreferrer" @endif
        class="flex flex-1 flex-col"
    >
        <div class="relative mb-4 aspect-[4/4.3] overflow-hidden rounded-lg bg-[#121215]">
            <img
                src="{{ asset($product['image']) }}"
                alt="{{ $product['name'] }}"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                loading="lazy"
            >
        </div>

        <div class="flex flex-1 flex-col justify-between gap-2.5 px-1 pb-1">
            <div class="space-y-0.5">
                <h3 class="text-base font-medium leading-snug text-white transition group-hover:text-[#DFBA78]">
                    {{ $product['name'] }}
                </h3>
                <p class="text-sm text-[#9C9992]">
                    {{ $product['subtitle'] }}
                </p>
            </div>

            <p class="pt-1 text-base font-semibold text-[#C9A05C]">
                {{ \App\Data\ProductCatalog::formatRupiah((int) $product['price']) }}
            </p>
        </div>
    </a>
</article>
