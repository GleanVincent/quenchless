@extends('layouts.storefront')

@section('content')
    @php
        $specs = collect($product->specs ?? [])
            ->filter(fn ($value, $label): bool => trim((string) $label) !== '' && trim((string) $value) !== '')
            ->all();
        $inStock = (int) $product->stock > 0;
        $galleryImages = $product->gallery_urls;
        $hasSlider = count($galleryImages) > 1;
    @endphp

    <section class="min-h-[75vh] bg-[#0E0E10] px-4 pt-24 pb-16 sm:px-6 sm:pt-28 sm:pb-20 lg:px-8">
        <div class="mx-auto max-w-7xl">
            {{-- Breadcrumb & Aksi Kembali --}}
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-5">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-[#B8B5AE]">
                    <a href="{{ route('home') }}" class="transition hover:text-[#DFBA78]">Beranda</a>
                    <span aria-hidden="true" class="text-white/30">/</span>
                    <a href="{{ route('catalog') }}" class="transition hover:text-[#DFBA78]">Katalog</a>
                    <span aria-hidden="true" class="text-white/30">/</span>
                    <a
                        href="{{ route('catalog', ['kategori' => $product->category]) }}"
                        class="transition hover:text-[#DFBA78]"
                    >
                        {{ $product->category_label }}
                    </a>
                    <span aria-hidden="true" class="text-white/30">/</span>
                    <span class="font-medium text-white">{{ $product->name }}</span>
                </nav>

                <div class="flex items-center gap-4">
                    @if (auth()->user()?->isAdmin())
                        <a
                            href="{{ route('admin.products.edit', $product) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C9A05C]/45 bg-[#C9A05C]/10 px-4 py-1.5 text-sm font-medium text-[#DFBA78] transition hover:bg-[#C9A05C] hover:text-[#0E0E10]"
                        >
                            <span>Edit produk ini</span>
                        </a>
                    @endif

                    <a
                        href="{{ route('catalog') }}"
                        class="inline-flex items-center gap-2 text-sm font-medium text-[#B8B5AE] transition hover:text-[#DFBA78]"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span>Kembali ke katalog</span>
                    </a>
                </div>
            </div>

            {{-- Konten Utama Detail Produk --}}
            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Kolom Kiri: Slider Galeri Foto Produk --}}
                <div class="lg:col-span-5" data-product-gallery data-gallery-count="{{ count($galleryImages) }}">
                    <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-[#141418] p-3 shadow-[0_24px_60px_-28px_rgba(0,0,0,0.9)]">
                        <div class="relative aspect-[4/4.3] overflow-hidden rounded-xl bg-[#0B0B0D]">
                            {{-- Track Slider --}}
                            <div
                                data-gallery-track
                                class="flex h-full w-full transition-transform duration-300 ease-out"
                                style="transform: translateX(0%);"
                            >
                                @foreach ($galleryImages as $index => $imageUrl)
                                    <button
                                        type="button"
                                        data-gallery-open-lightbox="{{ $index }}"
                                        aria-label="Perbesar foto {{ $index + 1 }} dari {{ $product->name }}"
                                        class="group relative h-full w-full shrink-0 cursor-zoom-in overflow-hidden bg-[#0B0B0D] focus:outline-none"
                                    >
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $product->name }} — foto {{ $index + 1 }}"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02]"
                                            @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
                                        >
                                    </button>
                                @endforeach
                            </div>

                            {{-- Badge Koleksi Unggulan --}}
                            @if ($product->featured)
                                <span class="pointer-events-none absolute top-3.5 left-3.5 z-10 inline-flex items-center rounded-full border border-[#C9A05C]/50 bg-[#0E0E10]/85 px-3.5 py-1 text-xs font-medium tracking-wide text-[#DFBA78] backdrop-blur-sm">
                                    Koleksi Unggulan
                                </span>
                            @endif

                            {{-- Penanda Nomor Foto & Ikon Perbesar --}}
                            <div class="absolute top-3.5 right-3.5 z-10 flex items-center gap-2">
                                @if ($hasSlider)
                                    <span
                                        data-gallery-counter
                                        class="rounded-full border border-white/15 bg-[#0E0E10]/80 px-2.5 py-1 text-xs font-semibold tabular-nums text-white/90 backdrop-blur-sm"
                                    >
                                        1 / {{ count($galleryImages) }}
                                    </span>
                                @endif
                                <button
                                    type="button"
                                    data-gallery-zoom-current
                                    aria-label="Perbesar foto"
                                    title="Perbesar foto"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/15 bg-[#0E0E10]/80 text-white/85 backdrop-blur-sm transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 7.5v6m-3-3h6m4.5 0a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                                    </svg>
                                </button>
                            </div>

                            {{-- Tombol Panah Kiri / Kanan Slider --}}
                            @if ($hasSlider)
                                <button
                                    type="button"
                                    data-gallery-prev
                                    aria-label="Foto sebelumnya"
                                    class="absolute top-1/2 left-3 z-10 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-[#0E0E10]/80 text-white shadow-lg backdrop-blur-sm transition hover:border-[#C9A05C]/70 hover:bg-[#0E0E10] hover:text-[#DFBA78]"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    data-gallery-next
                                    aria-label="Foto berikutnya"
                                    class="absolute top-1/2 right-3 z-10 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-[#0E0E10]/80 text-white shadow-lg backdrop-blur-sm transition hover:border-[#C9A05C]/70 hover:bg-[#0E0E10] hover:text-[#DFBA78]"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>

                                {{-- Titik Indikator Slide di Bawah Foto --}}
                                <div class="absolute inset-x-0 bottom-3 z-10 flex items-center justify-center gap-1.5">
                                    @foreach ($galleryImages as $index => $imageUrl)
                                        <button
                                            type="button"
                                            data-gallery-dot="{{ $index }}"
                                            aria-label="Pilih foto {{ $index + 1 }}"
                                            class="h-1.5 rounded-full transition-all {{ $index === 0 ? 'w-5 bg-[#DFBA78]' : 'w-1.5 bg-white/45 hover:bg-white/75' }}"
                                        ></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Deretan Thumbnail Galeri --}}
                        @if ($hasSlider)
                            <div class="mt-3 grid grid-cols-5 gap-2" role="tablist" aria-label="Pilih foto produk">
                                @foreach ($galleryImages as $index => $imageUrl)
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                        data-gallery-thumb="{{ $index }}"
                                        aria-label="Lihat foto {{ $index + 1 }}"
                                        class="relative aspect-[4/4.3] overflow-hidden rounded-lg border bg-[#0B0B0D] transition {{ $index === 0 ? 'border-[#DFBA78] ring-2 ring-[#DFBA78]/40 opacity-100' : 'border-white/10 opacity-55 hover:border-white/30 hover:opacity-90' }}"
                                    >
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="Thumbnail {{ $index + 1 }} {{ $product->name }}"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Lightbox Fullscreen untuk Zoom Detail --}}
                    <div
                        id="sf-gallery-lightbox"
                        aria-hidden="true"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Tampilan penuh foto {{ $product->name }}"
                        class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/92 p-4 backdrop-blur-sm sm:p-8"
                    >
                        <button
                            type="button"
                            data-lightbox-close
                            aria-label="Tutup tampilan penuh"
                            class="absolute top-4 right-4 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:border-[#C9A05C] hover:text-[#DFBA78]"
                        >
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        @if ($hasSlider)
                            <button
                                type="button"
                                data-gallery-prev
                                aria-label="Foto sebelumnya"
                                class="absolute top-1/2 left-3 z-10 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:border-[#C9A05C] hover:text-[#DFBA78] sm:left-6"
                            >
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                            </button>

                            <button
                                type="button"
                                data-gallery-next
                                aria-label="Foto berikutnya"
                                class="absolute top-1/2 right-3 z-10 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:border-[#C9A05C] hover:text-[#DFBA78] sm:right-6"
                            >
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        @endif

                        <div class="relative flex max-h-[88vh] max-w-5xl flex-col items-center gap-3">
                            <img
                                data-lightbox-img
                                src="{{ $galleryImages[0] ?? $product->image_url }}"
                                alt="{{ $product->name }}"
                                class="max-h-[80vh] max-w-full rounded-xl object-contain shadow-2xl"
                            >
                            <p data-lightbox-caption class="text-sm font-medium text-white/80">
                                {{ $product->name }} @if ($hasSlider) &bull; <span data-lightbox-counter>1 / {{ count($galleryImages) }}</span> @endif
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Informasi, Deskripsi, Spesifikasi & Tombol WhatsApp --}}
                <div class="space-y-8 lg:col-span-7">
                    <div class="space-y-3 border-b border-white/10 pb-6">
                        <div class="flex flex-wrap items-center gap-3">
                            <a
                                href="{{ route('catalog', ['kategori' => $product->category]) }}"
                                class="inline-flex items-center rounded-full border border-[#C9A05C]/40 bg-[#C9A05C]/10 px-3.5 py-1 text-sm font-medium text-[#DFBA78] transition hover:bg-[#C9A05C]/20"
                            >
                                {{ $product->category_label }}
                            </a>

                            @if ($inStock)
                                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3.5 py-1 text-sm font-medium text-emerald-300">
                                    <span class="h-2 w-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                    Stok tersedia ({{ $product->stock }} unit)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-amber-500/10 px-3.5 py-1 text-sm font-medium text-amber-200">
                                    <span class="h-2 w-2 rounded-full bg-amber-400" aria-hidden="true"></span>
                                    Stok sementara kosong
                                </span>
                            @endif
                        </div>

                        <h1 class="font-serif-display text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-5xl">
                            {{ $product->name }}
                        </h1>

                        <p class="text-base text-[#B8B5AE] sm:text-lg">
                            {{ $product->subtitle }}
                        </p>

                        <div class="pt-2">
                            <p class="text-sm text-[#9C9992]">Harga Showroom</p>
                            <p class="mt-0.5 text-2xl font-bold tracking-tight text-[#DFBA78] sm:text-3xl">
                                {{ $formattedPrice }}
                            </p>
                        </div>
                    </div>

                    {{-- Deskripsi Produk (sesuai isian Admin) --}}
                    <div class="space-y-3">
                        <h2 class="font-serif-display text-xl font-semibold text-white sm:text-2xl">
                            Deskripsi Produk
                        </h2>
                        <div class="max-w-2xl text-base leading-relaxed text-[#D0CEC8]">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>

                    {{-- Spesifikasi Teknis (tampil dinamis sesuai isian Admin) --}}
                    @if (count($specs) > 0)
                        <div class="space-y-4">
                            <h2 class="font-serif-display text-xl font-semibold text-white sm:text-2xl">
                                Spesifikasi
                            </h2>
                            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                @foreach ($specs as $specName => $specValue)
                                    <div class="rounded-xl border border-white/10 bg-[#141418] px-4 py-3.5">
                                        <dt class="text-sm font-medium text-[#C9A05C]">{{ $specName }}</dt>
                                        <dd class="mt-1 text-base text-white/95">{{ $specValue }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                    {{-- Tombol Pesan via WhatsApp & Info Showroom --}}
                    <div class="space-y-4 border-t border-white/10 pt-6">
                        <div class="flex flex-wrap items-center gap-3.5">
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="sf-btn-gold inline-flex min-h-12 items-center justify-center gap-2.5 rounded-full px-7 py-3 text-base font-semibold"
                            >
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                                <span>{{ $inStock ? 'Pesan via WhatsApp' : 'Tanya Pre-Order via WhatsApp' }}</span>
                            </a>

                            <a
                                href="{{ route('catalog', ['kategori' => $product->category]) }}"
                                class="sf-btn-outline inline-flex min-h-12 items-center justify-center rounded-full px-6 py-3 text-sm font-medium"
                            >
                                Lihat {{ $product->category_label }} lainnya
                            </a>
                        </div>

                        <p class="text-sm text-[#9C9992]">
                            Ingin mencoba langsung? Kunjungi showroom kami di {{ config('quenchless.showroom.address') }} ({{ config('quenchless.showroom.hours') }}) atau hubungi {{ $storeProfile->whatsapp_number }}.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Koleksi Lainnya --}}
            @if (count($relatedProducts) > 0)
                <div class="mt-16 border-t border-white/10 pt-12 sm:mt-20">
                    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                        <h2 class="font-serif-display text-2xl font-bold text-white sm:text-3xl">
                            Koleksi Lainnya
                        </h2>
                        <a
                            href="{{ route('catalog') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-[#C9A05C] transition hover:text-[#DFBA78]"
                        >
                            <span>Lihat semua katalog</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="sf-products-grid grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-4">
                        @foreach ($relatedProducts as $related)
                            <x-storefront.product-card :product="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryRoot = document.querySelector('[data-product-gallery]');
            if (!galleryRoot) {
                return;
            }

            const images = @js($galleryImages);
            const total = images.length;
            const track = galleryRoot.querySelector('[data-gallery-track]');
            const counter = galleryRoot.querySelector('[data-gallery-counter]');
            const thumbs = Array.from(galleryRoot.querySelectorAll('[data-gallery-thumb]'));
            const dots = Array.from(galleryRoot.querySelectorAll('[data-gallery-dot]'));
            const prevButtons = Array.from(galleryRoot.querySelectorAll('[data-gallery-prev]'));
            const nextButtons = Array.from(galleryRoot.querySelectorAll('[data-gallery-next]'));
            const lightbox = document.getElementById('sf-gallery-lightbox');
            const lightboxImg = lightbox ? lightbox.querySelector('[data-lightbox-img]') : null;
            const lightboxCounter = lightbox ? lightbox.querySelector('[data-lightbox-counter]') : null;
            const lightboxClose = lightbox ? lightbox.querySelector('[data-lightbox-close]') : null;

            let activeIndex = 0;
            let touchStartX = null;

            const updateGallery = function (nextIndex) {
                if (total === 0) {
                    return;
                }
                activeIndex = ((nextIndex % total) + total) % total;

                if (track) {
                    track.style.transform = 'translateX(-' + (activeIndex * 100) + '%)';
                }

                if (counter) {
                    counter.textContent = (activeIndex + 1) + ' / ' + total;
                }

                if (lightboxImg) {
                    lightboxImg.src = images[activeIndex];
                }

                if (lightboxCounter) {
                    lightboxCounter.textContent = (activeIndex + 1) + ' / ' + total;
                }

                thumbs.forEach(function (thumb, idx) {
                    const isActive = idx === activeIndex;
                    thumb.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    thumb.classList.toggle('border-[#DFBA78]', isActive);
                    thumb.classList.toggle('ring-2', isActive);
                    thumb.classList.toggle('ring-[#DFBA78]/40', isActive);
                    thumb.classList.toggle('opacity-100', isActive);
                    thumb.classList.toggle('border-white/10', !isActive);
                    thumb.classList.toggle('opacity-55', !isActive);
                });

                dots.forEach(function (dot, idx) {
                    const isActive = idx === activeIndex;
                    dot.classList.toggle('w-5', isActive);
                    dot.classList.toggle('bg-[#DFBA78]', isActive);
                    dot.classList.toggle('w-1.5', !isActive);
                    dot.classList.toggle('bg-white/45', !isActive);
                });
            };

            const openLightbox = function (index) {
                if (!lightbox) {
                    return;
                }
                updateGallery(index);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            };

            const closeLightbox = function () {
                if (!lightbox) {
                    return;
                }
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            };

            prevButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    updateGallery(activeIndex - 1);
                });
            });

            nextButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    updateGallery(activeIndex + 1);
                });
            });

            thumbs.forEach(function (thumb) {
                thumb.addEventListener('click', function () {
                    updateGallery(Number(thumb.getAttribute('data-gallery-thumb') || 0));
                });
            });

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    updateGallery(Number(dot.getAttribute('data-gallery-dot') || 0));
                });
            });

            galleryRoot.querySelectorAll('[data-gallery-open-lightbox]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openLightbox(Number(btn.getAttribute('data-gallery-open-lightbox') || activeIndex));
                });
            });

            const zoomCurrentBtn = galleryRoot.querySelector('[data-gallery-zoom-current]');
            if (zoomCurrentBtn) {
                zoomCurrentBtn.addEventListener('click', function () {
                    openLightbox(activeIndex);
                });
            }

            if (lightboxClose) {
                lightboxClose.addEventListener('click', closeLightbox);
            }

            if (lightbox) {
                lightbox.addEventListener('click', function (event) {
                    if (event.target === lightbox) {
                        closeLightbox();
                    }
                });
            }

            // Dukungan geser (swipe) di HP
            if (track && total > 1) {
                track.addEventListener('touchstart', function (event) {
                    touchStartX = event.changedTouches[0].clientX;
                }, { passive: true });

                track.addEventListener('touchend', function (event) {
                    if (touchStartX === null) {
                        return;
                    }
                    const deltaX = event.changedTouches[0].clientX - touchStartX;
                    touchStartX = null;
                    if (Math.abs(deltaX) >= 40) {
                        updateGallery(deltaX < 0 ? activeIndex + 1 : activeIndex - 1);
                    }
                }, { passive: true });
            }

            document.addEventListener('keydown', function (event) {
                const isLightboxOpen = lightbox && !lightbox.classList.contains('hidden');
                if (event.key === 'Escape' && isLightboxOpen) {
                    closeLightbox();
                } else if (total > 1 && event.key === 'ArrowLeft') {
                    updateGallery(activeIndex - 1);
                } else if (total > 1 && event.key === 'ArrowRight') {
                    updateGallery(activeIndex + 1);
                }
            });
        });
    </script>
@endsection
