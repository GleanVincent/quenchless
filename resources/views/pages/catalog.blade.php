@extends('layouts.storefront')

@section('content')
    @php
        $contactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : route('home') . '#kontak';
    @endphp

    <section class="relative min-h-[75vh] bg-[#0E0E10] px-4 pt-24 pb-16 sm:px-6 sm:pt-28 sm:pb-24 lg:px-8">
        {{-- Cahaya hangat tipis di sisi atas panggung galeri --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 h-80 bg-[radial-gradient(ellipse_55%_70%_at_25%_0%,rgba(201,160,92,0.10),transparent_72%)]" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl">
            {{-- Masthead Galeri: Judul Editorial + Pencarian & Urutan sejajar tanpa kotak SaaS --}}
            <header class="flex flex-col gap-6 pb-6 lg:flex-row lg:items-end lg:justify-between lg:gap-10">
                <div class="max-w-xl">
                    <h1 class="font-serif-display text-3xl font-semibold tracking-tight text-[#F5F2EB] sm:text-5xl">
                        Koleksi Instrumen
                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#9E9A92] sm:text-base">
                        Pilihan gitar, bass, drum, keyboard, amplifier, dan perangkat audio di showroom {{ config('quenchless.name') }}.
                    </p>
                </div>

                {{-- Bar Pencarian & Urutkan Bergaya Minimalis Garis Bawah --}}
                <form
                    id="sf-catalog-form"
                    action="{{ route('catalog') }}"
                    method="GET"
                    class="grid w-full grid-cols-[minmax(0,1fr)_auto] items-end gap-3 sm:gap-4 lg:w-auto lg:min-w-[460px]"
                >
                    <input id="catalog-category" type="hidden" name="kategori" value="{{ $selectedCategory }}">

                    <div class="relative">
                        <label class="sr-only" for="catalog-search">Cari produk</label>
                        <span class="pointer-events-none absolute top-1/2 left-0 -translate-y-1/2 text-[#9E9A92]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input
                            id="catalog-search"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            autocomplete="off"
                            placeholder="Cari nama, merek, atau spesifikasi..."
                            class="w-full border-0 border-b border-white/20 bg-transparent py-2.5 pr-8 pl-7 text-sm text-[#F5F2EB] placeholder:text-white/35 transition-colors focus:border-[#C9A05C] focus:outline-none sm:text-[15px]"
                        >
                        <span
                            id="sf-catalog-loading"
                            class="pointer-events-none absolute top-1/2 right-1 hidden h-4 w-4 -translate-y-1/2 animate-spin rounded-full border-2 border-[#C9A05C]/30 border-t-[#C9A05C]"
                            aria-hidden="true"
                        ></span>
                    </div>

                    <div class="relative">
                        <label class="sr-only" for="catalog-sort">Urutkan produk</label>
                        <select
                            id="catalog-sort"
                            name="urutkan"
                            class="appearance-none border-0 border-b border-white/20 bg-transparent py-2.5 pr-7 pl-1 text-sm text-[#F5F2EB] transition-colors focus:border-[#C9A05C] focus:outline-none"
                        >
                            <option value="unggulan" class="bg-[#141417] text-white" @selected($selectedSort === 'unggulan')>Unggulan</option>
                            <option value="nama" class="bg-[#141417] text-white" @selected($selectedSort === 'nama')>Nama A–Z</option>
                            <option value="harga_terendah" class="bg-[#141417] text-white" @selected($selectedSort === 'harga_terendah')>Termurah</option>
                            <option value="harga_tertinggi" class="bg-[#141417] text-white" @selected($selectedSort === 'harga_tertinggi')>Termahal</option>
                        </select>
                        <span class="pointer-events-none absolute top-1/2 right-1 -translate-y-1/2 text-[#9E9A92]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </div>
                </form>
            </header>

            {{-- Rel Tab Kategori Editorial (garis bawah kuningan aktif, tanpa kapsul berlebih) --}}
            <div class="mb-7 border-y border-white/10">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-1 sm:gap-x-8" role="group" aria-label="Pilih kategori instrumen">
                    <button
                        type="button"
                        data-category-pill=""
                        aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                        class="relative inline-flex items-baseline gap-1.5 py-3.5 text-sm font-medium transition-colors {{ $selectedCategory === '' ? 'text-[#DFBA78]' : 'text-[#9E9A92] hover:text-[#F5F2EB]' }}"
                    >
                        <span>Semua</span>
                        <span data-pill-count class="text-xs tabular-nums {{ $selectedCategory === '' ? 'text-[#DFBA78]/85' : 'text-white/35' }}">{{ $totalProducts }}</span>
                        <span data-pill-bar class="pointer-events-none absolute inset-x-0 bottom-0 h-[2px] bg-[#C9A05C] transition-opacity {{ $selectedCategory === '' ? 'opacity-100' : 'opacity-0' }}" aria-hidden="true"></span>
                    </button>

                    @foreach ($categories as $slug => $label)
                        @php
                            $count = (int) ($categoryCounts[$slug] ?? 0);
                            $isActive = $selectedCategory === $slug;
                        @endphp
                        <button
                            type="button"
                            data-category-pill="{{ $slug }}"
                            aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                            class="relative inline-flex items-baseline gap-1.5 py-3.5 text-sm font-medium transition-colors {{ $isActive ? 'text-[#DFBA78]' : 'text-[#9E9A92] hover:text-[#F5F2EB]' }}"
                        >
                            <span>{{ $label }}</span>
                            <span data-pill-count class="text-xs tabular-nums {{ $isActive ? 'text-[#DFBA78]/85' : 'text-white/35' }}">{{ $count }}</span>
                            <span data-pill-bar class="pointer-events-none absolute inset-x-0 bottom-0 h-[2px] bg-[#C9A05C] transition-opacity {{ $isActive ? 'opacity-100' : 'opacity-0' }}" aria-hidden="true"></span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Daftar Produk (Live AJAX Update) --}}
            <div id="sf-catalog-results" class="transition-opacity duration-150">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-sm">
                    <p class="text-[#9E9A92]" aria-live="polite">
                        Menampilkan <span class="font-medium tabular-nums text-[#F5F2EB]">{{ count($products) }}</span> dari <span class="tabular-nums">{{ $totalProducts }}</span> produk
                        @if ($selectedCategory !== '' && isset($categories[$selectedCategory]))
                            <span class="text-white/40">di kategori</span> <span class="text-[#DFBA78]">{{ $categories[$selectedCategory] }}</span>
                        @endif
                        @if ($searchQuery !== '')
                            <span class="text-white/40">untuk</span> <span class="text-[#F5F2EB]">&ldquo;{{ $searchQuery }}&rdquo;</span>
                        @endif
                    </p>

                    @if ($searchQuery !== '' || $selectedCategory !== '' || $selectedSort !== 'unggulan')
                        <a
                            href="{{ route('catalog') }}"
                            data-catalog-reset
                            class="text-sm font-medium text-[#DFBA78] underline decoration-[#C9A05C]/50 underline-offset-4 transition-colors hover:text-white"
                        >
                            Tampilkan semua
                        </a>
                    @endif
                </div>

                @if (count($products) > 0)
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
                        @foreach ($products as $product)
                            <x-storefront.product-card :product="$product" />
                        @endforeach
                    </div>
                @else
                    <div class="border-y border-white/10 py-16 text-center">
                        <h2 class="font-serif-display text-2xl font-semibold text-[#F5F2EB]">Belum ada produk yang cocok</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#9E9A92]">
                            Coba kata kunci yang lebih singkat, ganti kategori lain, atau tanyakan ketersediaan unit langsung ke showroom kami.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                            <a
                                href="{{ route('catalog') }}"
                                data-catalog-reset
                                class="sf-btn-gold inline-flex rounded-full px-6 py-2.5 text-sm font-semibold"
                            >
                                Lihat semua produk
                            </a>
                            <a
                                href="{{ $contactUrl }}"
                                class="sf-btn-outline inline-flex rounded-full px-6 py-2.5 text-sm font-medium"
                            >
                                Tanya stok ke showroom
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Strip Konsultasi Showroom Tenang di Bawah Katalog --}}
            <div class="mt-16 flex flex-col items-start justify-between gap-6 border-t border-white/10 pt-10 sm:mt-20 sm:flex-row sm:items-center">
                <div class="max-w-xl space-y-1.5">
                    <h2 class="font-serif-display text-2xl font-semibold text-[#F5F2EB] sm:text-3xl">
                        Belum menemukan instrumen yang kamu cari?
                    </h2>
                    <p class="text-sm leading-relaxed text-[#9E9A92] sm:text-base">
                        Tim showroom Quenchless membantu rekomendasi spesifikasi, pengecekan unit terbaru, hingga pesanan custom.
                    </p>
                </div>
                <a
                    href="{{ $contactUrl }}"
                    class="sf-btn-gold inline-flex shrink-0 items-center justify-center rounded-full px-7 py-3 text-sm font-semibold"
                >
                    Hubungi Tim Kami
                </a>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('sf-catalog-form');
            const searchInput = document.getElementById('catalog-search');
            const categoryInput = document.getElementById('catalog-category');
            const sortSelect = document.getElementById('catalog-sort');
            const resultsContainer = document.getElementById('sf-catalog-results');
            const spinner = document.getElementById('sf-catalog-loading');
            const pills = Array.from(document.querySelectorAll('[data-category-pill]'));

            if (!form || !searchInput || !categoryInput || !resultsContainer) {
                return;
            }

            let debounceTimer = null;
            let activeController = null;

            const syncPills = function (activeSlug) {
                pills.forEach(function (pill) {
                    const isActive = (pill.getAttribute('data-category-pill') || '') === activeSlug;
                    pill.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    pill.classList.toggle('text-[#DFBA78]', isActive);
                    pill.classList.toggle('text-[#9E9A92]', !isActive);

                    const countEl = pill.querySelector('[data-pill-count]');
                    if (countEl) {
                        countEl.classList.toggle('text-[#DFBA78]/85', isActive);
                        countEl.classList.toggle('text-white/35', !isActive);
                    }

                    const bar = pill.querySelector('[data-pill-bar]');
                    if (bar) {
                        bar.classList.toggle('opacity-100', isActive);
                        bar.classList.toggle('opacity-0', !isActive);
                    }
                });
            };

            const bindWishlistInResults = function () {
                resultsContainer.querySelectorAll('[data-wishlist-toggle]').forEach(function (button) {
                    button.addEventListener('click', function (event) {
                        event.preventDefault();
                        const nextState = button.getAttribute('aria-pressed') !== 'true';
                        button.setAttribute('aria-pressed', nextState ? 'true' : 'false');
                        button.classList.toggle('text-[#DFBA78]', nextState);
                        button.classList.toggle('text-white/80', !nextState);
                        const heartPath = button.querySelector('svg path');
                        if (heartPath) {
                            heartPath.setAttribute('fill', nextState ? 'currentColor' : 'none');
                        }
                    });
                });
            };

            const buildUrl = function () {
                const url = new URL(form.action, window.location.origin);
                const q = searchInput.value.trim();
                const kategori = categoryInput.value.trim();
                const urutkan = sortSelect ? sortSelect.value.trim() : 'unggulan';

                if (q !== '') {
                    url.searchParams.set('q', q);
                }
                if (kategori !== '') {
                    url.searchParams.set('kategori', kategori);
                }
                if (urutkan !== '' && urutkan !== 'unggulan') {
                    url.searchParams.set('urutkan', urutkan);
                }

                return url;
            };

            const fetchFilteredCatalog = async function () {
                const url = buildUrl();
                syncPills(categoryInput.value.trim());

                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();

                resultsContainer.classList.add('opacity-55');
                if (spinner) {
                    spinner.classList.remove('hidden');
                }

                try {
                    const response = await fetch(url.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: activeController.signal,
                    });

                    if (!response.ok) {
                        form.submit();
                        return;
                    }

                    const html = await response.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextResults = doc.getElementById('sf-catalog-results');

                    if (nextResults) {
                        resultsContainer.innerHTML = nextResults.innerHTML;
                        window.history.replaceState({}, '', url.toString());
                        bindWishlistInResults();
                    }
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        form.submit();
                    }
                } finally {
                    resultsContainer.classList.remove('opacity-55');
                    if (spinner) {
                        spinner.classList.add('hidden');
                    }
                }
            };

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchFilteredCatalog, 180);
            });

            if (sortSelect) {
                sortSelect.addEventListener('change', function () {
                    clearTimeout(debounceTimer);
                    fetchFilteredCatalog();
                });
            }

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    const slug = pill.getAttribute('data-category-pill') || '';
                    categoryInput.value = slug;
                    clearTimeout(debounceTimer);
                    fetchFilteredCatalog();
                });
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                clearTimeout(debounceTimer);
                fetchFilteredCatalog();
            });

            resultsContainer.addEventListener('click', function (event) {
                const resetLink = event.target.closest('[data-catalog-reset]');
                if (!resetLink) {
                    return;
                }
                event.preventDefault();
                searchInput.value = '';
                categoryInput.value = '';
                if (sortSelect) {
                    sortSelect.value = 'unggulan';
                }
                clearTimeout(debounceTimer);
                fetchFilteredCatalog();
            });
        });
    </script>
@endsection
