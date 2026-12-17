@extends('layouts.storefront')

@section('content')
    <div class="bg-[#0E0E10]">
        {{-- 1. HERO SECTION --}}
        <section class="relative overflow-hidden border-b border-white/[0.09]">
            <!-- Foto Ruang Panggung & 3 Spotlight Hangat -->
            <img
                src="{{ asset('images/placeholders/hero-stage-bg.jpg') }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-100 brightness-110"
                fetchpriority="high"
                decoding="async"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#0E0E10]/35 via-[#0E0E10]/10 to-[#0E0E10]/55" aria-hidden="true"></div>
            <div class="sf-hero-waveform pointer-events-none absolute inset-x-0 top-[52%] h-24 -translate-y-1/2 opacity-30" aria-hidden="true"></div>

            <div class="sf-hero-content relative flex flex-col justify-between px-5 pt-12 pb-10 sm:px-8 sm:pt-14 sm:pb-12">
                

                <!-- Tipografi besar dengan gitar di depan sisi kanan wordmark -->
                <div class="sf-hero-title relative my-8 flex flex-col items-center justify-center gap-4 sm:my-10 sm:gap-6 md:my-14">
                    <h1
                        class="font-serif-display relative z-10 w-full text-center font-bold tracking-[0.01em] text-white select-none text-[clamp(3.1rem,13vw,10.25rem)] leading-[0.88] drop-shadow-[0_18px_40px_rgba(0,0,0,0.85)]"
                    >
                        {{ config('quenchless.wordmark') }}
                    </h1>

                    <!-- Gitar Studio Cutout Transparan Overlap -->
                    <div class="sf-hero-guitar relative z-20 flex justify-center">
                        <div class="pointer-events-none absolute bottom-1 left-1/2 h-8 w-44 -translate-x-1/2 rounded-full bg-[#C9A05C]/25 blur-xl" aria-hidden="true"></div>
                        <svg class="sf-guitar-stand pointer-events-none absolute" viewBox="0 0 120 90" fill="none" aria-hidden="true">
                            <path d="M60 4v40M60 44L21 84M60 44l39 40M14 85h92M34 47c2 10 12 15 26 15s24-5 26-15" stroke="#171719" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M20 84h80" stroke="#5B4A35" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <img
                            src="{{ asset('images/placeholders/hero-guitar.png') }}"
                            alt="Gitar elektrik studio Quenchless Music"
                            class="relative h-72 w-auto object-contain drop-shadow-[0_26px_38px_rgba(0,0,0,0.92)] sm:h-88 md:h-[410px] lg:h-[490px]"
                            width="345"
                            height="1046"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </div>
                </div>

                <!-- Baris Bawah Hero: Tombol CTA & Penanda Tahun -->
                <div class="sf-hero-actions relative z-20 mt-4 flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a
                            href="#filosofi"
                            class="sf-btn-gold inline-flex items-center gap-2.5 rounded-full px-6 py-3 text-sm font-semibold tracking-wider uppercase"
                        >
                            <span>Kunjungi Showroom</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a
                            href="#koleksi"
                            class="sf-btn-outline inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-medium tracking-wider uppercase"
                        >
                            <span>Eksplorasi Profil</span>
                        </a>
                    </div>

                    <div class="text-left">
                        <p class="text-sm font-semibold tracking-[0.12em] uppercase leading-tight text-white">
                            Company<br class="hidden sm:inline"> Profile {{ config('quenchless.profile_year') }}
                        </p>
                        <p class="mt-1 text-sm font-medium tracking-[0.16em] uppercase text-white/65">
                            Est. {{ config('quenchless.established_year') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. MEREK INSTRUMEN --}}
        <section id="merek" class="sf-brands border-b border-white/[0.09] bg-[#121214]">
            <div class="sf-brand-heading">
                <h2>Merek Pilihan</h2>
                <span aria-hidden="true"></span>
                <p>Instrumen dari brand favorit musisi</p>
            </div>
            <div class="sf-brand-marquee" aria-label="Merek alat musik yang tersedia">
                <div class="sf-brand-track">
                    <ul class="sf-brand-list">
                        @foreach ($brands as $brand)
                            <li class="sf-brand-name sf-brand-name--{{ $brand['style'] }}">{{ $brand['name'] }}</li>
                        @endforeach
                    </ul>
                    <ul class="sf-brand-list" aria-hidden="true">
                        @foreach ($brands as $brand)
                            <li class="sf-brand-name sf-brand-name--{{ $brand['style'] }}">{{ $brand['name'] }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- 3. PROFIL PERUSAHAAN / FILOSOFI --}}
        <section id="filosofi" class="sf-profile border-b border-white/[0.09] bg-[#101013]">
            <div class="sf-profile-grid grid grid-cols-1 items-stretch lg:grid-cols-12">
                <div class="sf-profile-copy flex flex-col justify-center space-y-6 p-6 sm:p-10 lg:col-span-6 lg:p-14 xl:p-16">
                    <div class="space-y-2.5">
                        <p class="text-sm font-medium tracking-[0.2em] uppercase text-[#C9A05C]">
                            Profil Perusahaan
                        </p>
                        <h2 class="font-serif-display text-3xl font-bold leading-[1.04] uppercase text-white sm:text-4xl lg:text-5xl">
                            Filosofi<br>Suara Kami
                        </h2>
                    </div>

                    <p class="max-w-lg text-base leading-relaxed text-[#C2BFB8]">
                        Lebih dari sekadar toko, {{ config('quenchless.name') }} adalah rumah bagi para perajin, musisi, dan inovator audio. Kami menghadirkan instrumen pilihan kelas dunia serta layanan kustomisasi dan restorasi berstandar tinggi.
                    </p>

                    <div class="pt-1">
                        <a
                            href="#keunggulan"
                            class="sf-btn-outline inline-flex items-center gap-2.5 rounded-full px-6 py-3 text-sm font-medium tracking-wider uppercase"
                        >
                            <span>Pelajari Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="sf-profile-image p-4 pt-0 sm:p-6 sm:pt-0 lg:col-span-6 lg:p-6">
                    <div class="h-full overflow-hidden rounded-lg border border-white/10 bg-[#16161B]">
                        <img
                            src="{{ asset('images/placeholders/showroom.jpg') }}"
                            alt="Interior showroom Quenchless Music"
                            class="h-full min-h-[280px] w-full object-cover sm:min-h-[360px]"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. EMPAT KEUNGGULAN --}}
        <section id="keunggulan" class="sf-highlights border-b border-white/[0.09] bg-[#111114] px-5 py-9 sm:px-8 lg:px-10">
            <div class="sf-highlights-grid grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($highlights as $item)
                    <div class="flex items-start gap-3.5">
                        <div class="mt-0.5 shrink-0 text-[#C9A05C]">
                            @switch($item['icon'])
                                @case('shield')
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                    @break
                                @case('wrench')
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 016.336-4.486l-3.276 3.276a3.004 3.004 0 002.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852z" />
                                    </svg>
                                    @break
                                @case('award')
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                                    </svg>
                            @endswitch
                        </div>

                        <div class="space-y-0.5">
                            <h3 class="text-sm font-semibold tracking-[0.06em] uppercase text-white">
                                {{ $item['title'] }}
                            </h3>
                            <p class="text-sm leading-snug text-[#A8A59E]">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 5. KOLEKSI UNGGULAN --}}
        <section id="koleksi" class="sf-products bg-[#0E0E10] px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="sf-products-heading mb-7 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <h2 class="font-serif-display text-2xl font-bold uppercase tracking-wide text-white sm:text-3xl">
                    Proyek &amp; Koleksi Unggulan
                </h2>

                <a
                    href="{{ \Illuminate\Support\Facades\Route::has('catalog') ? route('catalog') : $whatsappUrl }}"
                    @if (!\Illuminate\Support\Facades\Route::has('catalog')) target="_blank" rel="noopener noreferrer" @endif
                    class="inline-flex items-center gap-2 text-sm font-semibold tracking-[0.12em] uppercase text-[#C9A05C] transition hover:text-[#DFBA78]"
                >
                    <span>{{ \Illuminate\Support\Facades\Route::has('catalog') ? 'Lihat Semua Katalog' : 'Lihat Semua Koleksi' }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="sf-products-grid grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                @foreach ($featuredProducts as $product)
                    <x-storefront.product-card :product="$product" />
                @endforeach
            </div>
        </section>
    </div>
@endsection
