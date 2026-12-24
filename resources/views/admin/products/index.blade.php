<x-layouts.app>
    <div class="flex flex-col gap-5 sm:gap-6">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm text-neutral-500 hover:text-amber-600 dark:text-neutral-400 dark:hover:text-amber-300">Profil toko
                    /</a>
                <h1 class="mt-2 text-2xl font-semibold text-neutral-900 dark:text-white">Produk</h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Kelola seluruh produk yang tampil di
                    katalog publik.</p>
            </div>
        </header>

        @if (session('status'))
            <p role="status"
                class="rounded-md border border-emerald-700/40 bg-emerald-950/30 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300">
                {{ session('status') }}
            </p>
        @endif

        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-2.5 sm:gap-3">
            <label class="sr-only" for="product-search">Cari produk</label>
            <input id="product-search" name="q" value="{{ $search }}" type="search"
                placeholder="Cari nama atau kategori"
                class="min-h-10 min-w-0 flex-1 max-w-md rounded-md border border-neutral-300 bg-white px-3 text-sm text-neutral-900 placeholder:text-neutral-500 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:placeholder:text-neutral-500">
            <button type="submit"
                class="min-h-10 shrink-0 rounded-md border border-neutral-300 px-4 text-sm font-medium text-neutral-800 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800">Cari</button>
        </form>

        {{-- Panel Tambah Produk (rapi, lebar penuh di HP & desktop, tidak memakan 1 kartu kosong tinggi) --}}
        <details @if (old('_product_form') === 'new-product') open @endif
            class="group rounded-xl border border-amber-500/40 bg-amber-50/60 transition dark:bg-amber-950/15">
            <summary
                class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3.5 text-neutral-800 transition hover:bg-amber-100/60 dark:text-neutral-200 dark:hover:bg-amber-950/25 sm:px-5">
                <span class="flex items-center gap-3">
                    <span
                        class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-neutral-950 shadow-xs">
                        <flux:icon name="plus" class="size-5" />
                    </span>
                    <span class="text-left">
                        <span class="block text-sm font-semibold text-neutral-900 dark:text-white">Tambah produk</span>
                        <span class="block text-xs text-neutral-600 dark:text-neutral-400">Buat kartu produk baru untuk katalog</span>
                    </span>
                </span>
                <span class="text-xs font-semibold text-amber-700 transition group-open:rotate-180 dark:text-amber-300">
                    <flux:icon name="chevron-down" class="size-4" />
                </span>
            </summary>
            <div class="border-t border-amber-500/25 p-4 sm:p-5">
                @include('admin.products._form', ['product' => $newProduct, 'formId' => 'new-product'])
            </div>
        </details>

        {{-- Grid Produk: 2 kolom rapi di HP, 3 kolom di tablet/desktop; kartu yang sedang diedit melebar penuh --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
            @forelse ($products as $product)
                <article id="product-{{ $product->id }}"
                    x-data="{ editing: @js(old('_product_form') === 'edit-product-' . $product->id) }"
                    x-bind:class="editing ? 'col-span-full' : ''"
                    class="relative flex flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-800 dark:bg-neutral-950">
                    <div x-show="!editing" class="flex flex-1 flex-col">
                        <div class="relative aspect-[4/4.2] overflow-hidden bg-neutral-900 sm:aspect-[4/3]">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                class="size-full object-cover" loading="lazy">
                            <span
                                class="absolute left-2 top-2 rounded-full bg-black/70 px-2 py-0.5 text-[10px] font-medium text-white backdrop-blur-xs sm:left-3 sm:top-3 sm:px-2.5 sm:py-1 sm:text-xs">{{ $product->category_label }}</span>
                            <div class="absolute right-2 top-2 flex items-center gap-1 sm:right-3 sm:top-3 sm:gap-2">
                                <form action="{{ route('admin.products.featured', $product) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        title="{{ $product->featured ? 'Hapus dari unggulan' : 'Jadikan unggulan' }}"
                                        aria-label="{{ $product->featured ? 'Hapus ' . $product->name . ' dari unggulan' : 'Jadikan ' . $product->name . ' unggulan' }}"
                                        class="flex size-7 items-center justify-center rounded-full bg-black/70 text-white backdrop-blur-xs transition hover:bg-black/85 sm:size-9 {{ $product->featured ? 'text-amber-300' : '' }}">
                                        <flux:icon name="star"
                                            class="size-3.5 sm:size-4 {{ $product->featured ? 'fill-current' : '' }}" />
                                    </button>
                                </form>
                                <button type="button" x-on:click="editing = true" title="Ubah produk"
                                    aria-label="Ubah {{ $product->name }}"
                                    class="flex size-7 items-center justify-center rounded-full bg-black/70 text-white backdrop-blur-xs transition hover:bg-amber-500 hover:text-neutral-950 sm:size-9">
                                    <flux:icon name="pencil-square" class="size-3.5 sm:size-4" />
                                </button>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus produk" aria-label="Hapus {{ $product->name }}"
                                        class="flex size-7 items-center justify-center rounded-full bg-black/70 text-white backdrop-blur-xs transition hover:bg-red-600 sm:size-9">
                                        <flux:icon name="trash" class="size-3.5 sm:size-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between gap-2 p-2.5 sm:p-4">
                            <div class="space-y-1">
                                <div class="flex items-start justify-between gap-1.5 sm:gap-3">
                                    <h2 class="line-clamp-2 text-xs font-semibold leading-snug text-neutral-900 dark:text-white sm:truncate sm:text-base">
                                        {{ $product->name }}
                                    </h2>
                                    @if ($product->featured)
                                        <span
                                            class="hidden shrink-0 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-900 dark:bg-amber-400/15 dark:text-amber-200 sm:inline-flex sm:text-[11px]">Unggulan</span>
                                    @endif
                                </div>
                                <p class="line-clamp-1 text-[11px] text-neutral-600 dark:text-neutral-400 sm:line-clamp-2 sm:min-h-10 sm:text-sm">
                                    {{ $product->subtitle }}
                                </p>
                            </div>

                            <div
                                class="flex flex-col gap-0.5 border-t border-neutral-100 pt-2 text-xs dark:border-neutral-800 sm:flex-row sm:items-center sm:justify-between sm:pt-3 sm:text-sm">
                                <span
                                    class="font-semibold text-neutral-900 dark:text-white">{{ \App\Data\ProductCatalog::formatRupiah($product->price) }}</span>
                                <span class="text-[11px] text-neutral-500 dark:text-neutral-400 sm:text-sm">Stok {{ $product->stock }}</span>
                            </div>
                        </div>
                    </div>

                    <div x-cloak x-show="editing" class="p-4 sm:p-5">
                        @include('admin.products._form', ['product' => $product, 'formId' => 'edit-product-' . $product->id])
                    </div>
                </article>
            @empty
                <p class="col-span-full py-10 text-center text-sm text-neutral-500 dark:text-neutral-400">Tidak ada produk
                    yang cocok.</p>
            @endforelse
        </div>

        {{ $products->links() }}
    </div>
</x-layouts.app>
