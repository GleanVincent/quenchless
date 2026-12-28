<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? (config('quenchless.name') . (config('quenchless.tagline') ? ' — ' . config('quenchless.tagline') : '')) }}</title>
    <meta name="description" content="{{ config('quenchless.name') }} — Kurasi instrumen musik premium, workshop luthier kustom, dan solusi audio studio profesional.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@500;600;700&family=Inter:wght@400;500;600;700;800&family=Kalam:wght@700&family=Lobster&family=Pacifico&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Roboto+Slab:wght@700;800&display=swap" rel="stylesheet">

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
        });
    </script>
</body>
</html>
