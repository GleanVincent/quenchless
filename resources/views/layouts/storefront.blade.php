<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? (config('quenchless.name') . (config('quenchless.tagline') ? ' — ' . config('quenchless.tagline') : '')) }}</title>
    <meta name="description" content="{{ config('quenchless.name') }} — Kurasi instrumen musik premium, workshop luthier kustom, dan solusi audio studio profesional.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@500;600;700&family=Inter:wght@400;500;600;700;800&family=Lobster&family=Pacifico&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Roboto+Slab:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="storefront-theme min-h-screen antialiased selection:bg-[#C9A05C] selection:text-[#0E0E10]">
    <div class="storefront-shell flex min-h-screen flex-col text-white">
        <x-storefront.navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-storefront.footer :compact="request()->routeIs('contact', 'catalog')" />
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.getElementById('sf-navbar');
            const toggleButton = document.getElementById('sf-mobile-menu-toggle');
            const closeButton = document.getElementById('sf-mobile-menu-close');
            const mobileDrawer = document.getElementById('sf-mobile-menu');
            const mobileBackdrop = document.getElementById('sf-mobile-backdrop');
            const openIcon = document.getElementById('sf-menu-open-icon');
            const closeIcon = document.getElementById('sf-menu-close-icon');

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
                if (navbar) {
                    navbar.classList.toggle('is-menu-open', isOpen);
                }
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden', isOpen);
                    closeIcon.classList.toggle('hidden', !isOpen);
                }
            };

            if (navbar) {
                const updateNavbarState = function () {
                    navbar.classList.toggle('is-scrolled', window.scrollY > 40);
                };

                updateNavbarState();
                requestAnimationFrame(updateNavbarState);
                window.addEventListener('load', updateNavbarState);
                window.addEventListener('hashchange', updateNavbarState);
                window.addEventListener('scroll', updateNavbarState, { passive: true });
            }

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

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        setDrawerState(false);
                    }
                });
            }

            const heroSection = document.getElementById('sf-hero-section');
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const hasFinePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            if (heroSection && !prefersReducedMotion && hasFinePointer) {
                let targetX = 0;
                let targetY = 0;
                let currentX = 0;
                let currentY = 0;
                let rafId = null;

                const stepParallax = function () {
                    currentX += (targetX - currentX) * 0.08;
                    currentY += (targetY - currentY) * 0.08;
                    heroSection.style.setProperty('--sf-px', currentX.toFixed(4));
                    heroSection.style.setProperty('--sf-py', currentY.toFixed(4));

                    if (Math.abs(targetX - currentX) > 0.001 || Math.abs(targetY - currentY) > 0.001) {
                        rafId = requestAnimationFrame(stepParallax);
                    } else {
                        rafId = null;
                    }
                };

                const queueParallax = function () {
                    if (!rafId) {
                        rafId = requestAnimationFrame(stepParallax);
                    }
                };

                heroSection.addEventListener('pointermove', function (event) {
                    const rect = heroSection.getBoundingClientRect();
                    if (!rect.width || !rect.height) {
                        return;
                    }
                    targetX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
                    targetY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
                    queueParallax();
                }, { passive: true });

                heroSection.addEventListener('pointerleave', function () {
                    targetX = 0;
                    targetY = 0;
                    queueParallax();
                });
            }

            document.querySelectorAll('[data-wishlist-toggle]').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    const active = button.getAttribute('aria-pressed') === 'true';
                    const nextState = !active;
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
        });
    </script>
</body>
</html>
