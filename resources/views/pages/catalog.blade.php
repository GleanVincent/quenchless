@extends('layouts.storefront')

@section('content')
    <section class="min-h-[60vh] bg-[#0E0E10] px-4 pt-24 pb-12 sm:px-6 sm:pt-28 sm:pb-16 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 border-b border-white/10 pb-6 sm:mb-10">
                <p class="mb-2 text-sm font-semibold tracking-[0.2em] uppercase text-[#C9A05C]">
                    Koleksi Quenchless Music
                </p>
                <h1 class="font-serif-display text-3xl font-bold tracking-wide text-white sm:text-4xl">
                    Katalog
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#A8A59E] sm:text-base">
                    Temukan instrumen dan perlengkapan musik pilihan kami.
                </p>
            </div>

            <form
                id="sf-catalog-form"
                action="{{ route('catalog') }}"
                method="GET"
                class="mb-5 grid gap-3 sm:grid-cols-[minmax(0,1fr)_220px_auto]"
            >
                <label class="sr-only" for="catalog-search">Cari katalog</label>
                <div class="relative">
                    <input
                        id="catalog-search"
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        autocomplete="off"
                        placeholder="Ketik nama, jenis, atau spesifikasi produk..."
                        class="min-h-11 w-full rounded-lg border border-white/15 bg-[#16161B] px-4 pr-10 text-sm text-white placeholder:text-white/40 focus:border-[#C9A05C] focus:outline-none focus:ring-1 focus:ring-[#C9A05C]"
                    >
                    <span
                        id="sf-catalog-loading"
                        class="pointer-events-none absolute top-1/2 right-3 hidden h-4 w-4 -translate-y-1/2 animate-spin rounded-full border-2 border-[#C9A05C]/30 border-t-[#C9A05C]"
                        aria-hidden="true"
                    ></span>
                </div>

                <label class="sr-only" for="catalog-category">Pilih kategori</label>
                <select
                    id="catalog-category"
                    name="kategori"
                    class="min-h-11 rounded-lg border border-white/15 bg-[#16161B] px-4 text-sm text-white focus:border-[#C9A05C] focus:outline-none focus:ring-1 focus:ring-[#C9A05C]"
                >
                    <option value="" class="bg-[#16161B] text-white">Semua kategori</option>
                    @foreach ($categories as $slug => $label)
                        <option value="{{ $slug }}" class="bg-[#16161B] text-white" @selected($selectedCategory === $slug)>{{ $label }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="sf-btn-gold min-h-11 rounded-lg px-6 text-sm font-semibold tracking-wide uppercase"
                >
                    Cari
                </button>
            </form>

            {{-- Filter Cepat Kategori (Klik Langsung Tampil) --}}
            <div class="mb-7 flex flex-wrap items-center gap-2" role="group" aria-label="Filter cepat kategori">
                <button
                    type="button"
                    data-category-pill=""
                    aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                    class="rounded-full border px-4 py-1.5 text-sm font-medium transition {{ $selectedCategory === '' ? 'border-[#C9A05C] bg-[#C9A05C] text-[#0E0E10]' : 'border-white/15 bg-[#141418] text-white/80 hover:border-[#C9A05C]/60 hover:text-[#DFBA78]' }}"
                >
                    Semua
                </button>
                @foreach ($categories as $slug => $label)
                    <button
                        type="button"
                        data-category-pill="{{ $slug }}"
                        aria-pressed="{{ $selectedCategory === $slug ? 'true' : 'false' }}"
                        class="rounded-full border px-4 py-1.5 text-sm font-medium transition {{ $selectedCategory === $slug ? 'border-[#C9A05C] bg-[#C9A05C] text-[#0E0E10]' : 'border-white/15 bg-[#141418] text-white/80 hover:border-[#C9A05C]/60 hover:text-[#DFBA78]' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div id="sf-catalog-results" class="transition-opacity duration-150">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm text-[#A8A59E]" aria-live="polite">
                        Menampilkan {{ count($products) }} dari {{ $totalProducts }} produk
                    </p>
                    @if ($searchQuery !== '' || $selectedCategory !== '')
                        <a
                            href="{{ route('catalog') }}"
                            data-catalog-reset
                            class="text-sm font-medium text-[#C9A05C] transition hover:text-[#DFBA78]"
                        >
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
                        <a
                            href="{{ route('catalog') }}"
                            data-catalog-reset
                            class="sf-btn-gold mt-5 inline-flex rounded-full px-5 py-2.5 text-sm font-semibold"
                        >
                            Lihat semua katalog
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('sf-catalog-form');
            const searchInput = document.getElementById('catalog-search');
            const categorySelect = document.getElementById('catalog-category');
            const resultsContainer = document.getElementById('sf-catalog-results');
            const spinner = document.getElementById('sf-catalog-loading');
            const pills = Array.from(document.querySelectorAll('[data-category-pill]'));

            if (!form || !searchInput || !categorySelect || !resultsContainer) {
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
                    pill.classList.toggle('border-white/15', !isActive);
                    pill.classList.toggle('bg-[#141418]', !isActive);
                    pill.classList.toggle('text-white/80', !isActive);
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
                        button.classList.toggle('text-white/75', !nextState);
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
                const kategori = categorySelect.value.trim();

                if (q !== '') {
                    url.searchParams.set('q', q);
                }
                if (kategori !== '') {
                    url.searchParams.set('kategori', kategori);
                }

                return url;
            };

            const fetchFilteredCatalog = async function () {
                const url = buildUrl();
                syncPills(categorySelect.value.trim());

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

            categorySelect.addEventListener('change', function () {
                clearTimeout(debounceTimer);
                fetchFilteredCatalog();
            });

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    const slug = pill.getAttribute('data-category-pill') || '';
                    categorySelect.value = slug;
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
                categorySelect.value = '';
                clearTimeout(debounceTimer);
                fetchFilteredCatalog();
            });
        });
    </script>
@endsection
