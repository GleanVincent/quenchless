@props([
    'compact' => false,
])

@php
    $homeUrl = route('home');
    $catalogUrl = \Illuminate\Support\Facades\Route::has('catalog') ? route('catalog') : $homeUrl . '#koleksi';
    $contactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : $homeUrl . '#kontak';
    $whatsappUrl = \App\Data\ProductCatalog::whatsappUrl();
    $storeProfile = \App\Models\StoreProfile::current();
    $showroomAddress = config('quenchless.showroom.address');
    $showroomEmail = config('quenchless.showroom.email');
    $showroomHours = config('quenchless.showroom.hours');
    $mapsUrl = config('quenchless.showroom.maps_url');
    $mapsEmbedUrl = config('quenchless.showroom.maps_embed_url');
    $facebookUrl = config('quenchless.social.facebook');
    $instagramUrl = config('quenchless.social.instagram');
@endphp

<footer id="kontak" class="relative overflow-hidden border-t border-[#C9A05C]/25 bg-[#0A0A0C] text-white">
    {{-- Latar belakang bernuansa showroom gelap hangat --}}
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <img
            src="{{ asset('images/placeholders/showroom.jpg') }}"
            alt=""
            class="h-full w-full object-cover object-center opacity-20 saturate-75"
            loading="lazy"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B0A09]/95 via-[#120F0C]/90 to-[#0B0A09]/92"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_60%_70%_at_25%_35%,rgba(201,160,92,0.12),transparent_70%)]"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 {{ $compact ? 'py-6' : 'py-14 lg:py-16' }} sm:px-6 lg:px-8">
        @unless ($compact)
        {{-- Bagian Utama: Hubungi Kami + Peta Google Maps --}}
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Kolom Kiri: Info Kontak & Follow Us --}}
            <div class="space-y-7 lg:col-span-6">
                <div class="space-y-2">
                    <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#C9A05C]">
                        {{ config('quenchless.name') }}
                    </p>
                    <h2 class="font-serif-display text-3xl font-bold tracking-wide text-white sm:text-4xl">
                        Hubungi Kami
                    </h2>
                </div>

                <ul class="space-y-4 text-sm text-white/90 sm:text-base">
                    <li>
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group inline-flex items-start gap-3.5 transition hover:text-[#DFBA78]"
                        >
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center text-[#DFBA78]">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1C10.61 21 3 13.39 3 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.25 1.01l-2.2 2.2z" />
                                </svg>
                            </span>
                            <span class="font-medium tracking-wide">{{ $storeProfile->whatsapp_number }}</span>
                        </a>
                    </li>

                    <li>
                        <a
                            href="mailto:{{ $showroomEmail }}"
                            class="group inline-flex items-start gap-3.5 transition hover:text-[#DFBA78]"
                        >
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center text-[#DFBA78]">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4.24l-8 4.99-8-4.99V6l8 5 8-5v2.24z" />
                                </svg>
                            </span>
                            <span class="break-all uppercase tracking-wide">{{ $showroomEmail }}</span>
                        </a>
                    </li>

                    <li class="flex items-start gap-3.5">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center text-[#DFBA78]">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" />
                            </svg>
                        </span>
                        <div class="space-y-1">
                            <a
                                href="{{ $mapsUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="block leading-relaxed transition hover:text-[#DFBA78]"
                            >
                                {{ $showroomAddress }}
                            </a>
                            <p class="text-sm text-[#B8B5AE]">{{ $showroomHours }}</p>
                        </div>
                    </li>
                </ul>

                {{-- Follow Us --}}
                <div class="space-y-3 pt-1">
                    <h3 class="font-serif-display text-xl font-semibold text-white">
                        Follow Us
                    </h3>
                    <div class="flex flex-wrap items-center gap-3">
                        <a
                            href="{{ $facebookUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook {{ config('quenchless.name') }}"
                            title="Facebook"
                            class="sf-btn-gold inline-flex h-11 w-11 items-center justify-center rounded-lg text-[#0E0E10]"
                        >
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z" />
                            </svg>
                        </a>

                        <a
                            href="{{ $instagramUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram {{ config('quenchless.name') }}"
                            title="Instagram"
                            class="sf-btn-gold inline-flex h-11 w-11 items-center justify-center rounded-lg text-[#0E0E10]"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-linecap="round" />
                            </svg>
                        </a>

                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="WhatsApp {{ config('quenchless.name') }}"
                            title="WhatsApp"
                            class="sf-btn-gold inline-flex h-11 w-11 items-center justify-center rounded-lg text-[#0E0E10]"
                        >
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.86 9.86 0 004.74 1.2h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm5.82 14.08c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36h.55c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.5-.14.14-.29.3-.13.58.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.28 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Google Maps Quenchless Musik Palembang --}}
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border border-[#C9A05C]/30 bg-[#141418] shadow-[0_24px_60px_-24px_rgba(0,0,0,0.92)]">
                    <div class="relative h-[310px] w-full bg-[#18181c] sm:h-[360px]">
                        <iframe
                            src="{{ $mapsEmbedUrl }}"
                            title="Lokasi {{ config('quenchless.showroom.name') }} di Google Maps"
                            class="h-full w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-white/10 bg-[#111114] px-4 py-3 text-sm">
                        <span class="font-medium text-white/90">{{ config('quenchless.showroom.name') }}</span>
                        <a
                            href="{{ $mapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 font-semibold text-[#DFBA78] transition hover:text-white"
                        >
                            <span>Buka di Google Maps</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endunless

        {{-- Baris Bawah: Copyright & Navigasi Ringkas --}}
        <div class="{{ $compact ? '' : 'mt-12 border-t border-white/10 pt-6' }} flex flex-col items-start justify-between gap-4 text-sm text-[#B8B5AE] sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ config('quenchless.name') }}. Seluruh hak cipta dilindungi.</p>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ $homeUrl }}" class="transition hover:text-[#DFBA78]">Tentang Kami</a>
                <a href="{{ $catalogUrl }}" class="transition hover:text-[#DFBA78]">Produk</a>
                <a href="{{ $contactUrl }}" class="transition hover:text-[#DFBA78]">Hubungi</a>
                @guest
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}" class="text-white/45 transition hover:text-[#DFBA78]">Admin</a>
                    @endif
                @endguest
                <span class="text-white/40">Est. {{ config('quenchless.established_year') }}</span>
            </div>
        </div>
    </div>
</footer>
