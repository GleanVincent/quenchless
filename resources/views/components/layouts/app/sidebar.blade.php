<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="touch-manipulation lg:hidden" icon="x-mark" />

        <a href="{{ auth()->user()->isAdmin() ? route('home') : route('dashboard') }}"
            class="mr-5 flex items-center gap-3">
            <span
                class="flex size-8 items-center justify-center rounded-md bg-amber-500 font-serif text-lg font-bold text-neutral-950">Q</span>
            <span class="flex flex-col">
                <span
                    class="font-serif text-sm font-bold tracking-wide text-neutral-900 dark:text-white">{{ config('quenchless.wordmark') }}</span>
                <span
                    class="mt-0.5 text-[9px] tracking-[0.2em] text-neutral-500 dark:text-neutral-400">{{ config('quenchless.subtitle') }}</span>
            </span>
        </a>

        <flux:navlist variant="outline">
            @if (auth()->user()->isAdmin())
                <flux:navlist.group heading="Kelola toko" class="grid">
                    <flux:navlist.item icon="archive-box" :href="route('admin.products.index')"
                        :current="request()->routeIs('admin.products.*')">Produk</flux:navlist.item>
                    <flux:navlist.item icon="cog" :href="route('admin.dashboard')"
                        :current="request()->routeIs('admin.dashboard')">Profil toko</flux:navlist.item>
                </flux:navlist.group>
            @else
                <flux:navlist.group heading="Akun" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')">Dashboard</flux:navlist.item>
                </flux:navlist.group>
            @endif
        </flux:navlist>

        <flux:spacer />

        @unless (auth()->user()->isAdmin())
            <flux:navlist variant="outline">
                <flux:navlist.item icon="home" :href="route('home')">Beranda toko</flux:navlist.item>
                <flux:navlist.item icon="squares-2x2" :href="route('catalog')">Katalog publik
                </flux:navlist.item>
            </flux:navlist>
        @endunless

        <!-- Desktop User Menu -->
        <flux:dropdown position="bottom" align="start">
            <flux:profile :name="auth()->user()->name" :initials="auth()->user()->initials()"
                icon-trailing="chevrons-up-down" />

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Pengaturan akun</flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="touch-manipulation lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Pengaturan akun</flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts

    <script>
        (function () {
            if (window.__quenchlessAdminSidebarBound) {
                return;
            }
            window.__quenchlessAdminSidebarBound = true;

            const isMobileViewport = () => window.matchMedia('(max-width: 1023px)').matches;

            const setSidebarMobileOpen = (open) => {
                const sidebar = document.querySelector('[data-flux-sidebar]');
                const backdrop = document.querySelector('[data-flux-sidebar-backdrop]');
                if (!sidebar) {
                    return;
                }

                sidebar.removeAttribute('data-flux-sidebar-cloak');
                sidebar.setAttribute('data-flux-sidebar-on-mobile', '');
                sidebar.classList.add('transition-transform');

                if (backdrop) {
                    backdrop.setAttribute('data-flux-sidebar-on-mobile', '');
                }

                if (open) {
                    sidebar.removeAttribute('data-flux-sidebar-collapsed-mobile');
                    sidebar.removeAttribute('inert');
                    if (backdrop) {
                        backdrop.removeAttribute('data-flux-sidebar-collapsed-mobile');
                    }
                } else {
                    sidebar.setAttribute('data-flux-sidebar-collapsed-mobile', '');
                    sidebar.setAttribute('inert', '');
                    if (backdrop) {
                        backdrop.setAttribute('data-flux-sidebar-collapsed-mobile', '');
                    }
                }
            };

            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('[data-flux-sidebar-toggle], [data-flux-sidebar-backdrop]');
                if (!trigger || !isMobileViewport()) {
                    return;
                }

                const sidebar = document.querySelector('[data-flux-sidebar]');
                if (!sidebar) {
                    return;
                }

                const wasHidden = sidebar.hasAttribute('data-flux-sidebar-cloak') ||
                    sidebar.hasAttribute('data-flux-sidebar-collapsed-mobile');

                window.setTimeout(function () {
                    const stillHidden = sidebar.hasAttribute('data-flux-sidebar-cloak') ||
                        sidebar.hasAttribute('data-flux-sidebar-collapsed-mobile');

                    if (stillHidden === wasHidden) {
                        if (window.customElements && window.customElements.get('ui-sidebar')) {
                            document.dispatchEvent(new CustomEvent('flux-sidebar-toggle', { bubbles: true }));
                            window.setTimeout(function () {
                                const afterEventHidden = sidebar.hasAttribute('data-flux-sidebar-cloak') ||
                                    sidebar.hasAttribute('data-flux-sidebar-collapsed-mobile');
                                if (afterEventHidden === wasHidden) {
                                    setSidebarMobileOpen(wasHidden);
                                }
                            }, 20);
                        } else {
                            setSidebarMobileOpen(wasHidden);
                        }
                    }
                }, 40);
            }, true);

            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape' || !isMobileViewport()) {
                    return;
                }
                const sidebar = document.querySelector('[data-flux-sidebar]');
                if (sidebar && !sidebar.hasAttribute('data-flux-sidebar-collapsed-mobile')) {
                    setSidebarMobileOpen(false);
                }
            });
        })();
    </script>
</body>

</html>