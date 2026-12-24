@extends('layouts.storefront')

@section('content')
    <section class="sf-products min-h-[60vh] bg-[#0E0E10] px-4 pt-24 pb-12 sm:px-6 sm:pt-28 sm:pb-16 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 border-b border-white/10 pb-6 sm:mb-10">
                <p class="mb-2 text-xs font-semibold tracking-[0.2em] uppercase text-[#C9A05C]">
                    Koleksi Quenchless Music
                </p>
                <h1 class="font-serif-display text-3xl font-bold tracking-wide text-white sm:text-4xl">
                    Katalog
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#A8A59E] sm:text-base">
                    Temukan instrumen dan perlengkapan musik pilihan kami.
                </p>
            </div>

            <form action="{{ route('catalog') }}" method="GET" class="mb-7 grid gap-3 sm:grid-cols-[minmax(0,1fr)_220px_auto]">
                <label class="sr-only" for="catalog-search">Cari katalog</label>
                <input
                    id="catalog-search"
                    type="search"
                    name="q"
                    value="{{ $searchQuery }}"
                    placeholder="Cari nama atau jenis produk..."
                    class="min-h-11 rounded-lg border border-white/15 bg-[#16161B] px-4 text-sm text-white placeholder:text-white/40 focus:border-[#C9A05C] focus:outline-none focus:ring-1 focus:ring-[#C9A05C]"
                >

                <label class="sr-only" for="catalog-category">Pilih kategori</label>
                <select
                    id="catalog-category"
                    name="kategori"
                    class="min-h-11 rounded-lg border border-white/15 bg-[#16161B] px-4 text-sm text-white focus:border-[#C9A05C] focus:outline-none focus:ring-1 focus:ring-[#C9A05C]"
                >
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $slug => $label)
                        <option value="{{ $slug }}" @selected($selectedCategory === $slug)>{{ $label }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="sf-btn-gold min-h-11 rounded-lg px-6 text-sm font-semibold tracking-wide uppercase"
                >
                    Cari
                </button>
            </form>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <p class="text-sm text-[#A8A59E]" aria-live="polite">
                    Menampilkan {{ count($products) }} dari {{ $totalProducts }} produk
                </p>
                @if ($searchQuery !== '' || $selectedCategory !== '')
                    <a href="{{ route('catalog') }}" class="text-sm font-medium text-[#C9A05C] transition hover:text-[#DFBA78]">
                        Hapus filter
                    </a>
                @endif
            </div>

            @if (count($products) > 0)
                <div class="sf-products-grid grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-4">
                    @foreach ($products as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-white/10 bg-[#141418] px-5 py-12 text-center">
                    <h2 class="text-lg font-semibold text-white">Produk tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-[#A8A59E]">Coba kata kunci atau kategori yang berbeda.</p>
                    <a href="{{ route('catalog') }}" class="sf-btn-gold mt-5 inline-flex rounded-full px-5 py-2.5 text-sm font-semibold">
                        Lihat semua katalog
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
