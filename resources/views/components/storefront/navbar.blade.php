@php
    $homeUrl = route('home');
    $catalogUrl = \Illuminate\Support\Facades\Route::has('catalog') ? route('catalog') : $homeUrl . '#koleksi';
    $whatsappUrl = \App\Data\ProductCatalog::whatsappUrl();
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $accountUrl = $isAdmin ? route('admin.dashboard') : route('dashboard');
@endphp

<header id="sf-navbar" class="sf-navbar fixed top-0 right-0 left-0 z-50 border-b border-transparent">
    <div class="mx-auto grid max-w-[1400px] grid-cols-[1fr_auto_1fr] items-center gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
        <!-- Tengah: Menu Desktop / Hamburger HP -->
        <div class="flex items-center">
            <nav aria-label="Navigasi utama" class="sf-desktop-nav hidden items-center gap-4 xl:gap-6 lg:flex">
                <a href="{{ $homeUrl }}#filosofi" class="whitespace-nowrap text-sm font-medium tracking-[0.06em] uppercase text-white/80 transition hover:text-[#C9A05C]">
                    Tentang Kami
                </a>
                <a href="{{ $catalogUrl }}" class="whitespace-nowrap text-sm font-medium tracking-[0.06em] uppercase text-white/80 transition hover:text-[#C9A05C]">
                    Katalog
                </a>
                <a href="{{ $homeUrl }}#koleksi" class="whitespace-nowrap text-sm font-medium tracking-[0.06em] uppercase text-white/80 transition hover:text-[#C9A05C]">
                    Portfolio
                </a>
                <a href="{{ $homeUrl }}#kontak" class="whitespace-nowrap text-sm font-medium tracking-[0.06em] uppercase text-white/80 transition hover:text-[#C9A05C]">
                    Hubungi
                </a>
            </nav>

            <button
                id="sf-mobile-menu-toggle"
                type="button"
                aria-expanded="false"
                aria-controls="sf-mobile-menu"
                aria-label="Buka menu navigasi"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white transition hover:border-[#C9A05C]/60 hover:text-[#C9A05C] lg:hidden"
            >
                <svg id="sf-menu-open-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5h16M4 12h16M4 17.5h16" />
                </svg>
                <svg id="sf-menu-close-icon" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                </svg>
            </button>
        </div>

        <!-- Kiri: Wordmark -->
        <a href="{{ $homeUrl }}" class="group flex flex-col items-center justify-center text-center">
            <span class="font-serif-display text-xl font-bold tracking-[0.08em] text-white transition group-hover:text-[#C9A05C] sm:text-[26px] leading-none">
                {{ config('quenchless.wordmark') }}
            </span>
            <span class="mt-1 text-sm font-medium tracking-[0.34em] text-white/65 leading-none">
                {{ config('quenchless.subtitle') }}
            </span>
        </a>

        <!-- Kanan: 3 Ikon Minimalis -->
        <div class="flex items-center justify-end gap-3 sm:gap-4">
            @if ($isAdmin)
                <details class="group relative hidden lg:block">
                    <summary
                        aria-label="Buka menu kelola toko" title="Kelola toko"
                        class="flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full text-[#DFBA78] transition hover:bg-white/5 xl:h-auto xl:w-auto xl:gap-1.5 xl:px-3 xl:py-2 xl:text-sm xl:font-medium">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span class="hidden xl:inline">Kelola toko</span>
                        <svg class="hidden size-4 transition group-open:rotate-180 xl:block" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <div
                        class="absolute right-0 top-full mt-2 w-52 rounded-xl border border-white/10 bg-[#141418] p-2 shadow-xl">
                        <a href="{{ route('admin.products.index') }}"
                            class="block rounded-lg px-3 py-2.5 text-sm text-white/85 transition hover:bg-white/5 hover:text-[#DFBA78]">
                            Kelola produk
                        </a>
                        <a href="{{ route('admin.dashboard') }}"
                            class="block rounded-lg px-3 py-2.5 text-sm text-white/85 transition hover:bg-white/5 hover:text-[#DFBA78]">
                            Profil toko
                        </a>
                    </div>
                </details>
            @endif

            <a
                href="{{ $catalogUrl }}"
                aria-label="Cari katalog"
                title="Lihat Katalog"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white/80 transition hover:bg-white/5 hover:text-[#C9A05C]"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </a>

            @if (\Illuminate\Support\Facades\Route::has('login'))
                <a
                    href="{{ auth()->check() ? $accountUrl : route('login') }}"
                    aria-label="{{ auth()->check() ? ($isAdmin ? 'Profil toko' : 'Dashboard akun') : 'Masuk admin' }}"
                    title="{{ auth()->check() ? ($isAdmin ? 'Profil toko' : 'Dashboard') : 'Masuk admin' }}"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white/80 transition hover:bg-white/5 hover:text-[#C9A05C]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0" />
                    </svg>
                </a>
            @endif

            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Konsultasi WhatsApp"
                title="Konsultasi WhatsApp"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white/80 transition hover:bg-white/5 hover:text-[#C9A05C]"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Drawer Menu HP & Tablet -->
    <div id="sf-mobile-menu" class="hidden border-t border-white/10 bg-[#121215] px-4 py-5 sm:px-6 lg:hidden">
        <nav aria-label="Navigasi seluler" class="flex flex-col gap-2">
            <a href="{{ $homeUrl }}#filosofi" class="rounded-lg px-3 py-2.5 text-base font-medium text-white/90 transition hover:bg-white/5 hover:text-[#C9A05C]">
                Tentang Kami
            </a>
            <a href="{{ $catalogUrl }}" class="rounded-lg px-3 py-2.5 text-base font-medium text-white/90 transition hover:bg-white/5 hover:text-[#C9A05C]">
                Katalog
            </a>
            <a href="{{ $homeUrl }}#koleksi" class="rounded-lg px-3 py-2.5 text-base font-medium text-white/90 transition hover:bg-white/5 hover:text-[#C9A05C]">
                Portfolio
            </a>
            <a href="{{ $homeUrl }}#kontak" class="rounded-lg px-3 py-2.5 text-base font-medium text-white/90 transition hover:bg-white/5 hover:text-[#C9A05C]">
                Hubungi Showroom
            </a>

            @if ($isAdmin)
                <div class="mt-2 border-t border-white/10 pt-3">
                    <p class="px-3 pb-1 text-xs font-semibold tracking-[0.12em] uppercase text-[#C9A05C]">
                        Pengelolaan toko
                    </p>
                    <a href="{{ route('admin.products.index') }}"
                        class="block rounded-lg px-3 py-2.5 text-base font-medium text-white/90 transition hover:bg-white/5 hover:text-[#C9A05C]">
                        Kelola produk
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
                        class="block rounded-lg px-3 py-2.5 text-base font-medium text-white/90 transition hover:bg-white/5 hover:text-[#C9A05C]">
                        Profil toko
                    </a>
                </div>
            @endif

            <div class="mt-3 flex flex-col gap-2.5 border-t border-white/10 pt-4">
                <a
                    href="{{ $whatsappUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="sf-btn-gold inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-semibold"
                >
                    Chat via WhatsApp
                </a>
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a
                        href="{{ auth()->check() ? $accountUrl : route('login') }}"
                        class="sf-btn-outline inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-medium"
                    >
                        {{ auth()->check() ? ($isAdmin ? 'Pengaturan akun' : 'Buka dashboard') : 'Masuk admin' }}
                    </a>
                @endif
            </div>
        </nav>
    </div>
</header>
