@extends('layouts.storefront')

@section('content')
    <section class="relative flex min-h-[75vh] items-center justify-center overflow-hidden bg-[#0E0E10] px-4 pt-28 pb-20 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_55%_45%_at_50%_20%,rgba(201,160,92,0.12),transparent_72%)]" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-xl text-center">
            <p class="text-xs font-semibold tracking-[0.26em] uppercase text-[#C9A05C]">
                Error 404
            </p>
            <h1 class="font-serif-display mt-3 text-4xl font-bold tracking-tight text-[#F5F2EB] sm:text-5xl">
                Halaman tidak ditemukan
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-[#A8A59E] sm:text-base">
                Tautan yang Anda buka mungkin sudah dipindahkan, produk telah terjual dan dihapus, atau alamat URL keliru.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('catalog') }}"
                    class="sf-btn-gold inline-flex min-h-11 items-center justify-center rounded-full px-6 py-2.5 text-sm font-semibold">
                    Jelajahi Katalog Produk
                </a>
                <a href="{{ route('home') }}"
                    class="sf-btn-outline inline-flex min-h-11 items-center justify-center rounded-full px-6 py-2.5 text-sm font-medium">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
