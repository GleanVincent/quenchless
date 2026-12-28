@props([
    'solid' => false,
])

@php
    $homeUrl = route('home');
    $catalogUrl = \Illuminate\Support\Facades\Route::has('catalog') ? route('catalog') : $homeUrl . '#koleksi';
    $contactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : $homeUrl . '#kontak';
    $whatsappUrl = \App\Data\ProductCatalog::whatsappUrl();
    $isAuthenticated = auth()->check();
    $user = auth()->user();
    $isAdmin = $isAuthenticated && $user->isAdmin();
    $accountUrl = $isAdmin ? route('admin.dashboard') : route('dashboard');
@endphp

<header
    id="sf-navbar"
    data-solid="{{ $solid ? 'true' : 'false' }}"
    class="sf-navbar {{ $isAdmin ? '' : 'sf-navbar--visitor' }} fixed top-0 right-0 left-0 z-50 border-b border-transparent {{ $solid ? 'is-scrolled sf-navbar--solid' : '' }}"
>
    <div class="mx-auto grid max-w-[1440px] grid-cols-[1fr_auto_1fr] items-center gap-2 px-4 py-3.5 sm:gap-4 sm:px-6 lg:px-8">
        <!-- Kiri: Tombol Burger (khusus Admin di HP & Desktop) / Menu Publik Desktop (Pengunjung) -->
        <div class="flex min-w-0 items-center justify-start">
            @if ($isAdmin)
                <button
                    id="sf-mobile-menu-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="sf-mobile-menu"
                    aria-label="Buka menu navigasi admin"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white transition hover:border-[#C9A05C]/60 hover:text-[#C9A05C]"
                >
                    <svg id="sf-menu-open-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5h16M4 12h16M4 17.5h16" />
                    </svg>
                    <svg id="sf-menu-close-icon" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            @else
                <nav aria-label="Navigasi utama" class="sf-desktop-nav hidden items-center lg:flex">
                    <a href="{{ $homeUrl }}"
                        class="whitespace-nowrap transition hover:text-[#DFBA78] {{ request()->routeIs('home') ? 'is-active text-[#DFBA78]' : 'text-[#F5F2EB]/90' }}">
                        Tentang Kami
                    </a>
                    <a href="{{ $catalogUrl }}"
                        class="whitespace-nowrap transition hover:text-[#DFBA78] {{ request()->routeIs('catalog', 'products.show') ? 'is-active text-[#DFBA78]' : 'text-[#F5F2EB]/90' }}">
                        Produk
                    </a>
                    <a href="{{ $contactUrl }}"
                        class="whitespace-nowrap transition hover:text-[#DFBA78] {{ request()->routeIs('contact') ? 'is-active text-[#DFBA78]' : 'text-[#F5F2EB]/90' }}">
                        Hubungi
                    </a>
                </nav>
            @endif
        </div>

        <!-- Tengah: Logo Script Quenchless Music -->
        <a href="{{ $homeUrl }}" aria-label="Quenchless Music — Beranda"
            class="sf-logo-mark group inline-flex flex-col items-end justify-self-center text-white transition-colors duration-200 hover:text-[#DFBA78]">
            <span class="sf-logo-script leading-none">Quenchless</span>
            <svg class="sf-logo-swash" viewBox="0 0 180 14" fill="none" aria-hidden="true">
                <path d="M6 9.5C52 3.2 98 4.2 134 8.2C152 10.1 166 9.6 175 7.6" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" />
            </svg>
            <span class="sf-logo-sub leading-none">Music</span>
        </a>

        <!-- Kanan: Akun & WhatsApp -->
        <div class="flex min-w-0 items-center justify-end gap-2 sm:gap-3.5">

            @if ($isAuthenticated)
                <details class="sf-account-dropdown group relative">
                    <summary
                        aria-label="Menu akun {{ $user->name }}"
                        title="{{ $user->name }}"
                        class="sf-icon-btn flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full border border-[#C9A05C]/35 bg-[#C9A05C]/12 text-xs font-semibold text-[#DFBA78] transition hover:border-[#C9A05C]/70 hover:bg-[#C9A05C]/20"
                    >
                        <span>{{ $user->initials() }}</span>
                    </summary>

                    <div class="absolute right-0 top-full mt-2.5 w-56 overflow-hidden rounded-xl border border-white/12 bg-[#141418] p-1.5 shadow-2xl">
                        <div class="border-b border-white/[0.08] px-3 py-2.5">
                            <p class="truncate text-xs font-semibold text-[#F5F2EB]">{{ $user->name }}</p>
                            <p class="truncate text-[11px] text-[#9E9A92]">{{ $user->email }}</p>
                        </div>

                        <div class="py-1">
                            @unless ($isAdmin)
                                <a href="{{ $accountUrl }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-[#D8D3C8] transition hover:bg-white/5 hover:text-[#DFBA78]">
                                    <span>Dashboard</span>
                                </a>
                            @endunless

                            @if (\Illuminate\Support\Facades\Route::has('settings.profile'))
                                <a href="{{ route('settings.profile') }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-[#D8D3C8] transition hover:bg-white/5 hover:text-[#DFBA78]">
                                    <span>Pengaturan akun</span>
                                </a>
                            @endif
                        </div>

                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <div class="border-t border-white/[0.08] pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium text-red-300 transition hover:bg-red-500/10 hover:text-red-200">
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </details>
            @endif

            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Konsultasi WhatsApp"
                title="Konsultasi WhatsApp"
                class="sf-icon-btn inline-flex h-9 w-9 items-center justify-center rounded-full text-white/80 transition hover:bg-white/5 hover:text-[#C9A05C]"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                </svg>
            </a>
        </div>
    </div>
</header>

@if ($isAdmin)
    <!-- Backdrop Sidebar Admin (HP & Desktop) -->
    <div
        id="sf-mobile-backdrop"
        aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-[60] bg-black/70 opacity-0 backdrop-blur-xs transition-opacity duration-300"
    ></div>

    <!-- Sidebar Burger Khusus Admin (HP & Desktop) -->
    <aside
        id="sf-mobile-menu"
        aria-label="Sidebar navigasi admin"
        aria-hidden="true"
        class="fixed inset-y-0 left-0 z-[70] flex w-[min(82vw,320px)] -translate-x-full flex-col border-r border-white/10 bg-[#101013] shadow-2xl transition-transform duration-300 ease-out"
    >
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-3.5">
            <a href="{{ $homeUrl }}" aria-label="Quenchless Music — Beranda"
                class="sf-logo-mark sf-logo-mark--sidebar inline-flex flex-col items-end text-white transition-colors hover:text-[#DFBA78]">
                <span class="sf-logo-script leading-none">Quenchless</span>
                <svg class="sf-logo-swash" viewBox="0 0 180 14" fill="none" aria-hidden="true">
                    <path d="M6 9.5C52 3.2 98 4.2 134 8.2C152 10.1 166 9.6 175 7.6" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" />
                </svg>
                <span class="sf-logo-sub leading-none">Music</span>
            </a>
            <button
                id="sf-mobile-menu-close"
                type="button"
                aria-label="Tutup menu navigasi"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-white/80 transition hover:border-[#C9A05C]/60 hover:text-[#C9A05C]"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                </svg>
            </button>
        </div>

        <nav aria-label="Navigasi seluler admin" class="flex flex-1 flex-col justify-between overflow-y-auto px-4 py-5">
            <div class="flex flex-col gap-1.5">
                <a href="{{ $homeUrl }}" class="rounded-lg px-3.5 py-2.5 text-base font-medium transition hover:bg-white/5 hover:text-[#C9A05C] {{ request()->routeIs('home') ? 'bg-white/5 text-[#DFBA78]' : 'text-white/90' }}">
                    Tentang Kami
                </a>
                <a href="{{ $catalogUrl }}" class="rounded-lg px-3.5 py-2.5 text-base font-medium transition hover:bg-white/5 hover:text-[#C9A05C] {{ request()->routeIs('catalog', 'products.show') ? 'bg-white/5 text-[#DFBA78]' : 'text-white/90' }}">
                    Produk
                </a>
                <a href="{{ $contactUrl }}" class="rounded-lg px-3.5 py-2.5 text-base font-medium transition hover:bg-white/5 hover:text-[#C9A05C] {{ request()->routeIs('contact') ? 'bg-white/5 text-[#DFBA78]' : 'text-white/90' }}">
                    Hubungi
                </a>

                <div class="mt-3 border-t border-white/10 pt-3">
                    <p class="px-3.5 pb-1.5 text-[11px] font-medium text-[#C9A05C]">
                        Kelola toko
                    </p>
                    <a href="{{ route('admin.products.index') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-base font-medium transition hover:bg-white/5 hover:text-[#C9A05C] {{ request()->routeIs('admin.products.*') ? 'bg-white/5 text-[#DFBA78]' : 'text-white/90' }}">
                        Kelola produk
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-base font-medium transition hover:bg-white/5 hover:text-[#C9A05C] {{ request()->routeIs('admin.dashboard') ? 'bg-white/5 text-[#DFBA78]' : 'text-white/90' }}">
                        Profil toko
                    </a>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-2.5 border-t border-white/10 pt-4">
                <div class="grid grid-cols-2 gap-2">
                    @if (\Illuminate\Support\Facades\Route::has('settings.profile'))
                        <a
                            href="{{ route('settings.profile') }}"
                            class="sf-btn-outline inline-flex items-center justify-center rounded-full px-3 py-2 text-xs font-medium"
                        >
                            Pengaturan akun
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="contents">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-full border border-red-500/35 bg-red-950/25 px-3 py-2 text-xs font-medium text-red-200 transition hover:border-red-400/60 hover:bg-red-900/35"
                            >
                                Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </nav>
    </aside>
@else
    <!-- Bottom Navigation Bar HP & Tablet khusus Pengunjung (Floating Full-Width Liquid Glass) -->
    <nav
        aria-label="Navigasi bawah seluler"
        class="sf-liquid-nav-wrap pointer-events-none fixed inset-x-0 bottom-0 z-50 flex justify-center lg:hidden"
    >
        <div
            id="sf-liquid-nav"
            class="sf-liquid-nav pointer-events-auto grid w-full max-w-lg grid-cols-3 items-center gap-1 p-1"
        >
            <a href="{{ $homeUrl }}"
                aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}"
                class="sf-liquid-nav-item {{ request()->routeIs('home') ? 'is-active' : '' }}">
                <svg class="h-[22px] w-[22px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Beranda</span>
            </a>

            <a href="{{ $catalogUrl }}"
                aria-current="{{ request()->routeIs('catalog', 'products.show') ? 'page' : 'false' }}"
                class="sf-liquid-nav-item {{ request()->routeIs('catalog', 'products.show') ? 'is-active' : '' }}">
                <svg class="h-[22px] w-[22px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>Produk</span>
            </a>

            <a href="{{ $contactUrl }}"
                aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}"
                class="sf-liquid-nav-item {{ request()->routeIs('contact') ? 'is-active' : '' }}">
                <svg class="h-[22px] w-[22px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
                <span>Hubungi</span>
            </a>
        </div>
    </nav>
@endif

<script>
    (function () {
        const initQuenchlessNavbar = function () {
            const navbar = document.getElementById('sf-navbar');
            const toggleButton = document.getElementById('sf-mobile-menu-toggle');
            const closeButton = document.getElementById('sf-mobile-menu-close');
            const mobileDrawer = document.getElementById('sf-mobile-menu');
            const mobileBackdrop = document.getElementById('sf-mobile-backdrop');
            const openIcon = document.getElementById('sf-menu-open-icon');
            const closeIcon = document.getElementById('sf-menu-close-icon');

            if (!navbar || navbar.dataset.navBound === 'true') {
                return;
            }
            navbar.dataset.navBound = 'true';

            const isAlwaysSolid = navbar.dataset.solid === 'true';

            const updateNavbarState = function () {
                navbar.classList.toggle('is-scrolled', isAlwaysSolid || window.scrollY > 40);
            };

            updateNavbarState();
            requestAnimationFrame(updateNavbarState);
            window.addEventListener('scroll', updateNavbarState, { passive: true });

            const setDrawerState = function (isOpen) {
                if (!toggleButton || !mobileDrawer) {
                    return;
                }
                toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                mobileDrawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                mobileDrawer.classList.toggle('-translate-x-full', !isOpen);
                mobileDrawer.classList.toggle('translate-x-0', isOpen);
                if (mobileBackdrop) {
                    mobileBackdrop.classList.toggle('opacity-0', !isOpen);
                    mobileBackdrop.classList.toggle('pointer-events-none', !isOpen);
                    mobileBackdrop.classList.toggle('opacity-100', isOpen);
                    mobileBackdrop.classList.toggle('pointer-events-auto', isOpen);
                }
                document.body.classList.toggle('overflow-hidden', isOpen);
                navbar.classList.toggle('is-menu-open', isOpen);
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden', isOpen);
                    closeIcon.classList.toggle('hidden', !isOpen);
                }
            };

            if (toggleButton && mobileDrawer) {
                toggleButton.addEventListener('click', function () {
                    const isCurrentlyOpen = toggleButton.getAttribute('aria-expanded') === 'true';
                    setDrawerState(!isCurrentlyOpen);
                });

                if (closeButton) {
                    closeButton.addEventListener('click', function () {
                        setDrawerState(false);
                    });
                }

                if (mobileBackdrop) {
                    mobileBackdrop.addEventListener('click', function () {
                        setDrawerState(false);
                    });
                }

                mobileDrawer.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        setDrawerState(false);
                    });
                });
            }

            if (!window.__quenchlessGlobalNavListeners) {
                window.__quenchlessGlobalNavListeners = true;

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        const openToggle = document.getElementById('sf-mobile-menu-toggle');
                        if (openToggle && openToggle.getAttribute('aria-expanded') === 'true') {
                            openToggle.click();
                        }
                        document.querySelectorAll('details.sf-account-dropdown[open]').forEach(function (el) {
                            el.removeAttribute('open');
                        });
                    }
                });

                document.addEventListener('click', function (event) {
                    document.querySelectorAll('details.sf-account-dropdown[open]').forEach(function (el) {
                        if (!el.contains(event.target)) {
                            el.removeAttribute('open');
                        }
                    });
                });
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initQuenchlessNavbar);
        } else {
            initQuenchlessNavbar();
        }
        document.addEventListener('livewire:navigated', initQuenchlessNavbar);
    })();
</script>
