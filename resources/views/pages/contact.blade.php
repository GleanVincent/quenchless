@extends('layouts.storefront')

@section('content')
    <section class="relative min-h-[82vh] overflow-hidden bg-[#0E0E10] px-4 pt-28 pb-16 sm:px-6 sm:pt-32 sm:pb-24 lg:px-8">
        {{-- Nuansa cahaya emas lembut di latar belakang --}}
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute inset-x-0 top-0 h-[420px] bg-[radial-gradient(ellipse_60%_50%_at_50%_0%,rgba(201,160,92,0.14),transparent_72%)]"></div>
        </div>

        <div class="relative mx-auto max-w-3xl">
            {{-- Header Contact Center --}}
            <header class="text-center">
                <span class="inline-flex items-center rounded-full border border-[#C9A05C]/30 bg-[#C9A05C]/10 px-4 py-1 text-xs font-semibold tracking-[0.2em] uppercase text-[#DFBA78]">
                    Contact Center
                </span>

                <h1 class="font-serif-display mt-4 text-3xl font-bold tracking-tight text-white sm:text-5xl">
                    Hubungi Tim {{ config('quenchless.wordmark') }}
                </h1>

                <div class="mx-auto mt-4 h-1 w-14 rounded-full bg-gradient-to-r from-[#DFBA78] via-[#C9A05C] to-[#A67C3E]" aria-hidden="true"></div>

                <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-[#B8B5AE]">
                    Konsultasi pilihan instrumen, cek stok showroom, servis &amp; custom gitar, hingga perangkat audio profesional tanpa ribet.
                </p>
            </header>

            {{-- Kartu Utama: Fast Response WA --}}
            <div class="mt-10 space-y-4">
                <a
                    href="{{ $whatsappUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group relative flex items-center justify-between gap-4 overflow-hidden rounded-2xl border border-emerald-400/25 bg-gradient-to-r from-[#0B5D4A] via-[#0E6D56] to-[#0A5241] px-5 py-5 text-left shadow-[0_20px_50px_-22px_rgba(16,185,129,0.45)] transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/50 hover:brightness-105 sm:px-7 sm:py-6"
                >
                    <div class="flex items-center gap-4 sm:gap-5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/20 transition group-hover:scale-105 sm:h-14 sm:w-14">
                            <svg class="h-6 w-6 sm:h-7 sm:w-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.86 9.86 0 004.74 1.2h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm5.82 14.08c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36h.55c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.5-.14.14-.29.3-.13.58.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.28 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-lg font-bold tracking-tight text-white sm:text-xl">
                                Fast Response WA
                            </p>
                            <p class="mt-0.5 text-sm text-emerald-50/85">
                                Klik untuk konsultasi harga, stok &amp; teknis &bull; {{ $storeProfile->whatsapp_number }}
                            </p>
                        </div>
                    </div>

                    <span class="relative flex h-3.5 w-3.5 shrink-0" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex h-3.5 w-3.5 rounded-full bg-emerald-400 ring-4 ring-emerald-400/25"></span>
                    </span>
                </a>

                {{-- 2 Kartu Sekunder: Portofolio (Instagram) & Showroom/Workshop (Google Maps) --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <a
                        href="{{ $instagramUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="sf-card group flex items-center gap-4 rounded-2xl px-5 py-5 transition sm:px-6"
                    >
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#C9A05C]/30 bg-[#C9A05C]/10 text-[#DFBA78] transition group-hover:bg-[#C9A05C] group-hover:text-[#0E0E10]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-linecap="round" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-base font-bold text-white transition group-hover:text-[#DFBA78]">
                                Portofolio
                            </p>
                            <p class="mt-0.5 text-sm text-[#A8A59E]">
                                Cek koleksi &amp; proyek di Instagram
                            </p>
                        </div>
                    </a>

                    <a
                        href="{{ $mapsUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="sf-card group flex items-center gap-4 rounded-2xl px-5 py-5 transition sm:px-6"
                    >
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#C9A05C]/30 bg-[#C9A05C]/10 text-[#DFBA78] transition group-hover:bg-[#C9A05C] group-hover:text-[#0E0E10]">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-base font-bold text-white transition group-hover:text-[#DFBA78]">
                                Showroom &amp; Workshop
                            </p>
                            <p class="mt-0.5 text-sm text-[#A8A59E]">
                                Cek lokasi di Google Maps
                            </p>
                        </div>
                    </a>
                </div>

                {{-- Peta Lokasi Interaktif Quenchless Musik Palembang --}}
                <div class="overflow-hidden rounded-2xl border border-[#C9A05C]/25 bg-[#141418] shadow-[0_24px_60px_-24px_rgba(0,0,0,0.92)]">
                    <div class="relative h-[320px] w-full bg-[#18181c] sm:h-[390px]">
                        <iframe
                            src="{{ $mapsEmbedUrl }}"
                            title="Lokasi {{ config('quenchless.showroom.name') }} di Google Maps"
                            class="h-full w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-white/10 bg-[#111114] px-5 py-4 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <div class="space-y-0.5">
                            <p class="font-semibold text-white">{{ config('quenchless.showroom.name') }}</p>
                            <p class="text-[#A8A59E]">{{ $storeProfile->address }}</p>
                            <p class="text-[#8E8B84]">{{ $storeProfile->hours }} &bull; {{ $storeProfile->email }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <a
                                href="{{ $facebookUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-2 text-sm font-medium text-white/85 transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]"
                            >
                                <span>Facebook</span>
                            </a>
                            <a
                                href="{{ $mapsUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="sf-btn-gold inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold"
                            >
                                <span>Buka di Maps</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Mengambang WhatsApp (Desktop; di HP sudah ada kartu WA & bottom bar) --}}
        <a
            href="{{ $whatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat WhatsApp {{ config('quenchless.name') }}"
            title="Chat via WhatsApp"
            class="fixed bottom-5 left-5 z-40 hidden h-13 w-13 items-center justify-center rounded-full bg-emerald-500 text-white shadow-[0_12px_30px_-8px_rgba(16,185,129,0.75)] transition hover:scale-105 hover:bg-emerald-400 lg:inline-flex"
        >
            <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.86 9.86 0 004.74 1.2h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm5.82 14.08c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36h.55c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.5-.14.14-.29.3-.13.58.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.28 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
            </svg>
        </a>
    </section>
@endsection
