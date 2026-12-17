@props([
    'division',
])

@php
    $href = \Illuminate\Support\Facades\Route::has('catalog')
        ? route('catalog', ['kategori' => $division['category']])
        : route('home') . '#koleksi';
@endphp

<a
    href="{{ $href }}"
    class="sf-card sf-division-card group flex flex-row items-stretch gap-3.5 rounded-xl p-3"
>
    <div class="relative w-20 shrink-0 overflow-hidden rounded-lg border border-white/10 bg-[#0E0E10] min-h-[112px]">
        <img
            src="{{ asset($division['image']) }}"
            alt="{{ $division['title'] }}"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            loading="lazy"
        >
    </div>

    <div class="flex min-w-0 flex-1 flex-col justify-between gap-2 py-0.5">
        <div class="space-y-1.5">
            <h3 class="text-sm font-semibold tracking-[0.04em] uppercase leading-snug text-white transition group-hover:text-[#DFBA78]">
                {{ $division['title'] }}
            </h3>
            <p class="text-sm leading-snug text-[#A8A59E] line-clamp-3">
                {{ $division['description'] }}
            </p>
        </div>

        <span class="inline-flex items-center gap-1.5 text-sm font-semibold tracking-wide text-white/90 transition group-hover:text-[#C9A05C]">
            <span>Lihat Detail</span>
            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">&rarr;</span>
        </span>
    </div>
</a>
