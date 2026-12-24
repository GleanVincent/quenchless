@extends('layouts.storefront')

@section('content')
    @php
        $contactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : route('home') . '#kontak';
    @endphp

    <section class="relative min-h-[75vh] overflow-hidden bg-[#0E0E10] px-4 pt-24 pb-16 sm:px-6 sm:pt-30 sm:pb-20 lg:px-8">
        {{-- Atmosfer sorotan emas halus di bagian atas katalog --}}
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute inset-x-0 top-0 h-[440px] bg-[radial-gradient(ellipse_65%_55%_at_50%_0%,rgba(201,160,92,0.14),transparent_72%)]"></div>
        </div>

        <div class="relative mx-auto max-w-7xl">
            {{-- Header Katalog Bergaya Galeri Instrumen --}}
            <header class="mb-8 border-b border-white/10 pb-8 sm:mb-10">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#C9A05C]/30 bg-[#C9A05C]/10 px-3.5 py-1 text-xs font-semibold tracking-[0.2em] uppercase text-[#DFBA78]">
                        Koleksi {{ config('quenchless.name') }}
                    </span>
                    <h1 class="font-serif-display mt-3.5 text-3xl font-bold tracking-wide text-white sm:text-5xl">
                        Katalog Instrumen
                    </h1>
                    <div class="mt-3.5 h-1 w-14 rounded-full bg-gradient-to-r from-[#DFBA78] via-[#C9A05C] to-transparent" aria-hidden="true"></div>
                    <p class="mt-4 text-sm leading-relaxed text-[#B8B5AE] sm:text-base">
                        Kurasi gitar, bass, drum, keyboard, amplifier, dan perangkat audio pilihan — klik setiap produk untuk melihat detail spesifikasi dan pemesanan langsung.
                    </p>
                </div>
            </header>

            {{-- Panel Pencarian, Urutkan & Filter Kategori Terpadu --}}
            <div class="mb-8 rounded-2xl border border-white/10 bg-[#131317]/95 p-3.5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.95)] backdrop-blur-sm sm:p-5">
                <form
                    id="sf-catalog-form"
                    action="{{ route('catalog') }}"
                    method="GET"
                    class="grid grid-cols-[minmax(0,1fr)_auto] gap-2.5 sm:gap-3 md:grid-cols-[minmax(0,1fr)_210px_auto]"
                >
                    <input id="catalog-category" type="hidden" name="kategori" value="{{ $selectedCategory }}">

                    {{-- Input Pencarian dengan Ikon & Tombol Hapus --}}
                    <label class="sr-only" for="catalog-search">Cari katalog</label>
                    <div class="relative col-span-2 md:col-span-1">
                        <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#9C9992]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input
                            id="catalog-search"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            autocomplete="off"
                            placeholder="Cari gitar, amplifier, merek, atau spesifikasi..."
                            class="min-h-12 w-full rounded-xl border border-white/12 bg-[#0E0E10] py-2.5 pr-11 pl-10 text-sm text-white placeholder:text-white/40 transition focus:border-[#C9A05C] focus:outline-none focus:ring-1 focus:ring-[#C9A05C]"
                        >
                        <span
                            id="sf-catalog-loading"
                            class="pointer-events-none absolute top-1/2 right-3.5 hidden h-4 w-4 -translate-y-1/2 animate-spin rounded-full border-2 border-[#C9A05C]/30 border-t-[#C9A05C]"
                            aria-hidden="true"
                        ></span>
                    </div>

                    {{-- Urutkan Produk --}}
                    <div class="relative">
                        <label class="sr-only" for="catalog-sort">Urutkan produk</label>
                        <select
                            id="catalog-sort"
                            name="urutkan"
                            class="min-h-12 w-full appearance-none rounded-xl border border-white/12 bg-[#0E0E10] py-2.5 pr-10 pl-4 text-sm text-white transition focus:border-[#C9A05C] focus:outline-none focus:ring-1 focus:ring-[#C9A05C]"
                        >
                            <option value="unggulan" class="bg-[#141418] text-white" @selected($selectedSort === 'unggulan')>Urutkan: Unggulan</option>
                            <option value="nama" class="bg-[#141418] text-white" @selected($selectedSort === 'nama')>Nama (A – Z)</option>
                            <option value="harga_terendah" class="bg-[#141418] text-white" @selected($selectedSort === 'harga_terendah')>Harga Terendah</option>
                            <option value="harga_tertinggi" class="bg-[#141418] text-white" @selected($selectedSort === 'harga_tertinggi')>Harga Tertinggi</option>
                        </select>
                        <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-[#9C9992]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </div>

                    <button
                        type="submit"
                        class="sf-btn-gold min-h-12 rounded-xl px-6 text-sm font-semibold tracking-wider uppercase"
                    >
                        Cari
                    </button>
                </form>

                {{-- Filter Cepat Kategori dengan Jumlah Produk --}}
                <div class="mt-3.5 border-t border-white/[0.08] pt-3.5 sm:mt-4 sm:pt-4">
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter cepat kategori">
                        <button
                            type="button"
                            data-category-pill=""
                            aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                            class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition {{ $selectedCategory === '' ? 'border-[#C9A05C] bg-[#C9A05C] text-[#0E0E10] shadow-[0_8px_20px_-10px_rgba(201,160,92,0.8)]' : 'border-white/12 bg-[#0E0E10]/80 text-white/80 hover:border-[#C9A05C]/55 hover:text-[#DFBA78]' }}"
                        >
                            <span>Semua</span>
                            <span data-pill-count class="rounded-full px-1.5 py-0.5 text-[11px] font-semibold leading-none {{ $selectedCategory === '' ? 'bg-[#0E0E10]/15 text-[#0E0E10]' : 'bg-white/10 text-white/65' }}">
                                {{ $totalProducts }}
                            </span>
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
                                class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition {{ $isActive ? 'border-[#C9A05C] bg-[#C9A05C] text-[#0E0E10] shadow-[0_8px_20px_-10px_rgba(201,160,92,0.8)]' : 'border-white/12 bg-[#0E0E10]/80 text-white/80 hover:border-[#C9A05C]/55 hover:text-[#DFBA78]' }}"
                            >
                                <span>{{ $label }}</span>
                                <span data-pill-count class="rounded-full px-1.5 py-0.5 text-[11px] font-semibold leading-none {{ $isActive ? 'bg-[#0E0E10]/15 text-[#0E0E10]' : 'bg-white/10 text-white/65' }}">
                                    {{ $count }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Hasil Katalog (Live AJAX Refresh) --}}
            <div id="sf-catalog-results" class="transition-opacity duration-150">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <p class="text-sm text-[#B8B5AE]" aria-live="polite">
                            Menampilkan <span class="font-semibold text-white">{{ count($products) }}</span> dari {{ $totalProducts }} produk
                        </p>

                        @if ($selectedCategory !== '' && isset($categories[$selectedCategory]))
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#C9A05C]/35 bg-[#C9A05C]/10 px-3 py-1 text-xs font-medium text-[#DFBA78]">
                                Kategori: {{ $categories[$selectedCategory] }}
                            </span>
                        @endif

                        @if ($searchQuery !== '')
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-white/85">
                                Kata kunci: &ldquo;{{ $searchQuery }}&rdquo;
                            </span>
                        @endif
                    </div>

                    @if ($searchQuery !== '' || $selectedCategory !== '' || $selectedSort !== 'unggulan')
                        <a
                            href="{{ route('catalog') }}"
                            data-catalog-reset
                            class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-semibold tracking-wide uppercase text-[#DFBA78] transition hover:border-[#C9A05C] hover:bg-[#C9A05C]/10"
                        >
                            <span>Reset filter</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                </div>

                @if (count($products) > 0)
                    <div class="sf-products-grid grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-5">
                        @foreach ($products as $product)
                            <x-storefront.product-card :product="$product" />
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-white/10 bg-[#141418] px-6 py-16 text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C9A05C]/30 bg-[#C9A05C]/10 text-[#DFBA78]">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <h2 class="font-serif-display mt-4 text-2xl font-bold text-white">Produk tidak ditemukan</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#A8A59E]">
                            Belum ada produk yang cocok dengan pencarian atau kategori tersebut. Coba ubah kata kunci atau lihat seluruh koleksi kami.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                            <a
                                href="{{ route('catalog') }}"
                                data-catalog-reset
                                class="sf-btn-gold inline-flex rounded-full px-6 py-2.5 text-sm font-semibold"
                            >
                                Lihat semua katalog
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

            {{-- Banner Konsultasi Showroom di Bawah Katalog --}}
            <div class="mt-14 overflow-hidden rounded-2xl border border-[#C9A05C]/25 bg-gradient-to-r from-[#161411] via-[#1B1712] to-[#141418] p-6 sm:mt-16 sm:p-8">
                <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
                    <div class="space-y-1.5">
                        <p class="text-xs font-semibold tracking-[0.2em] uppercase text-[#C9A05C]">
                            Layanan Showroom &amp; Custom
                        </p>
                        <h2 class="font-serif-display text-2xl font-bold text-white">
                            Belum menemukan instrumen yang kamu cari?
                        </h2>
                        <p class="max-w-xl text-sm leading-relaxed text-[#B8B5AE]">
                            Tim Quenchless siap membantu rekomendasi spesifikasi, pengecekan unit terbaru, hingga pesanan custom sesuai karakter suaramu.
                        </p>
                    </div>
                    <a
                        href="{{ $contactUrl }}"
                        class="sf-btn-gold inline-flex shrink-0 items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold tracking-wide"
                    >
                        <span>Hubungi Tim Kami</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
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
                    pill.classList.toggle('border-[#C9A05C]', isActive);
                    pill.classList.toggle('bg-[#C9A05C]', isActive);
                    pill.classList.toggle('text-[#0E0E10]', isActive);
                    pill.classList.toggle('border-white/12', !isActive);
                    pill.classList.toggle('bg-[#0E0E10]/80', !isActive);
                    pill.classList.toggle('text-white/80', !isActive);

                    const badge = pill.querySelector('[data-pill-count]');
                    if (badge) {
                        badge.classList.toggle('bg-[#0E0E10]/15', isActive);
                        badge.classList.toggle('text-[#0E0E10]', isActive);
                        badge.classList.toggle('bg-white/10', !isActive);
                        badge.classList.toggle('text-white/65', !isActive);
                    }
                });
            };

            const bindWishlistInResults = function () {
                resultsContainer.querySelectorAll('[data-wishlist-toggle]').forEach(function (button) {
                    button.addEventListener('click', function (event) {
                        event.preventDefault();
                        const nextState = button.getAttribute('aria-pressed') !== 'true';
                        button.setAttribute('aria-pressed', nextState ? 'true' : 'false');
                        button.classList.toggle('text-[#C9A05C]', nextState);
                        button.classList.toggle('border-[#C9A05C]/60', nextState);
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

                resultsContainer.classList.add('opacity-60');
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
                    resultsContainer.classList.remove('opacity-60');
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
