@php
    $homeUrl = route('home');
    $catalogUrl = \Illuminate\Support\Facades\Route::has('catalog') ? route('catalog') : $homeUrl . '#koleksi';
    $whatsappUrl = \App\Data\ProductCatalog::whatsappUrl();
@endphp

<footer id="kontak" class="border-t border-[#C9A05C]/20 bg-[#0A0A0C] text-white">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            <!-- Identitas Brand -->
            <div class="space-y-4">
                <div>
                    <p class="font-serif-display text-2xl font-bold tracking-[0.12em] text-white">
                        {{ config('quenchless.wordmark') }}
                    </p>
                    <p class="text-sm font-medium tracking-[0.28em] text-[#C9A05C]">
                        {{ config('quenchless.subtitle') }}
                    </p>
                </div>
                <p class="text-sm leading-relaxed text-[#B8B5AE]">
                    Rumah bagi perajin, musisi, dan pecinta instrumen musik dengan standar kurasi serta workshop luthier berkelas.
                </p>
                <p class="text-sm font-medium text-[#C9A05C]">
                    Berdiri sejak {{ config('quenchless.established_year') }}
                </p>
            </div>

            <!-- Navigasi Cepat -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold tracking-[0.16em] uppercase text-[#C9A05C]">
                    Navigasi
                </h3>
                <ul class="space-y-2.5 text-sm text-[#B8B5AE]">
                    <li>
                        <a href="{{ $homeUrl }}" class="transition hover:text-white">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ $homeUrl }}#merek" class="transition hover:text-white">Merek Alat Musik</a>
                    </li>
                    <li>
                        <a href="{{ $homeUrl }}#filosofi" class="transition hover:text-white">Filosofi Kami</a>
                    </li>
                    <li>
                        <a href="{{ $catalogUrl }}" class="transition hover:text-white">Koleksi Unggulan</a>
                    </li>
                </ul>
            </div>

            <!-- Showroom & Jam Buka -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold tracking-[0.16em] uppercase text-[#C9A05C]">
                    Showroom
                </h3>
                <div class="space-y-2.5 text-sm leading-relaxed text-[#B8B5AE]">
                    <p class="text-white/90">{{ config('quenchless.showroom.address') }}</p>
                    <p>{{ config('quenchless.showroom.hours') }}</p>
                    <p>{{ config('quenchless.showroom.email') }}</p>
                </div>
            </div>

            <!-- Konsultasi WhatsApp -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold tracking-[0.16em] uppercase text-[#C9A05C]">
                    Layanan Konsultasi
                </h3>
                <p class="text-sm leading-relaxed text-[#B8B5AE]">
                    Jadwalkan sesi coba instrumen di ruang akustik atau konsultasi spesifikasi kustom bersama tim kami.
                </p>
                <div class="space-y-3 pt-1">
                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="sf-btn-gold inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold"
                    >
                        <span>WhatsApp Showroom</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <p class="text-sm text-white/75">
                        {{ config('quenchless.whatsapp.display') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-6 text-sm text-[#B8B5AE] sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ config('quenchless.name') }}. Seluruh hak cipta dilindungi.</p>
            <p>Profil Resmi {{ config('quenchless.profile_year') }}</p>
        </div>
    </div>
</footer>
