<x-layouts.app>
    <div class="flex flex-col gap-6">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm text-neutral-500 hover:text-amber-600 dark:text-neutral-400 dark:hover:text-amber-300">Admin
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

        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap gap-3">
            <label class="sr-only" for="product-search">Cari produk</label>
            <input id="product-search" name="q" value="{{ $search }}" type="search"
                placeholder="Cari nama, slug, atau kategori"
                class="min-h-10 w-full max-w-md rounded-md border border-neutral-300 bg-white px-3 text-sm text-neutral-900 placeholder:text-neutral-500 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:placeholder:text-neutral-500">
            <button type="submit"
                class="min-h-10 rounded-md border border-neutral-300 px-4 text-sm font-medium text-neutral-800 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800">Cari</button>
        </form>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <details @if (old('_product_form') === 'new-product') open @endif
                class="group rounded-lg border border-dashed border-amber-500/60 bg-amber-50/50 dark:bg-amber-950/10">
                <summary
                    class="flex min-h-72 cursor-pointer list-none flex-col items-center justify-center gap-3 p-6 text-center text-neutral-700 transition hover:bg-amber-100/60 dark:text-neutral-300 dark:hover:bg-amber-950/20">
                    <span
                        class="flex size-12 items-center justify-center rounded-full border border-amber-600/40 text-amber-700 dark:text-amber-300">
                        <flux:icon name="plus" class="size-6" />
                    </span>
                    <span class="font-semibold">Tambah produk</span>
                    <span class="text-sm text-neutral-500 dark:text-neutral-400">Buat kartu produk baru</span>
                </summary>
                <div class="border-t border-amber-500/25 p-4">
                    @include('admin.products._form', ['product' => $newProduct, 'formId' => 'new-product'])
                </div>
            </details>

            @forelse ($products as $product)
                <article id="product-{{ $product->id }}"
                    x-data="{ editing: @js(old('_product_form') === 'edit-product-' . $product->id) }"
                    class="relative rounded-lg border border-neutral-200 bg-white dark:border-neutral-800 dark:bg-neutral-950">
                    <div x-show="!editing">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-t-lg bg-neutral-100 dark:bg-neutral-900">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="size-full object-cover"
                                loading="lazy">
                            <span
                                class="absolute left-3 top-3 rounded-full bg-black/65 px-2.5 py-1 text-xs font-medium text-white">{{ $product->category_label }}</span>
                            <div class="absolute right-3 top-3 flex items-center gap-2">
                                <form action="{{ route('admin.products.featured', $product) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        title="{{ $product->featured ? 'Hapus dari unggulan' : 'Jadikan unggulan' }}"
                                        aria-label="{{ $product->featured ? 'Hapus ' . $product->name . ' dari unggulan' : 'Jadikan ' . $product->name . ' unggulan' }}"
                                        class="flex size-9 items-center justify-center rounded-full bg-black/65 text-white transition hover:bg-black/85 {{ $product->featured ? 'text-amber-300' : '' }}">
                                        <flux:icon name="star"
                                            class="size-4 {{ $product->featured ? 'fill-current' : '' }}" />
                                    </button>
                                </form>
                                <button type="button" x-on:click="editing = true" title="Ubah produk"
                                    aria-label="Ubah {{ $product->name }}"
                                    class="flex size-9 items-center justify-center rounded-full bg-black/65 text-white transition hover:bg-amber-500 hover:text-neutral-950">
                                    <flux:icon name="pencil-square" class="size-4" />
                                </button>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus produk" aria-label="Hapus {{ $product->name }}"
                                        class="flex size-9 items-center justify-center rounded-full bg-black/65 text-white transition hover:bg-red-600">
                                        <flux:icon name="trash" class="size-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="space-y-2 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="truncate font-semibold text-neutral-900 dark:text-white">{{ $product->name }}
                                    </h2>
                                    <p class="mt-0.5 truncate text-xs text-neutral-500">{{ $product->slug }}</p>
                                </div>
                                @if ($product->featured)
                                    <span
                                        class="shrink-0 rounded-full bg-amber-100 px-2 py-1 text-[11px] font-semibold text-amber-900 dark:bg-amber-400/15 dark:text-amber-200">Unggulan</span>
                                @endif
                            </div>
                            <p class="line-clamp-2 min-h-10 text-sm text-neutral-600 dark:text-neutral-400">
                                {{ $product->subtitle }}
                            </p>
                            <div
                                class="flex items-center justify-between border-t border-neutral-100 pt-3 text-sm dark:border-neutral-800">
                                <span
                                    class="font-semibold text-neutral-900 dark:text-white">{{ \App\Data\ProductCatalog::formatRupiah($product->price) }}</span>
                                <span class="text-neutral-500 dark:text-neutral-400">Stok {{ $product->stock }}</span>
                            </div>
                        </div>
                    </div>
                    <div x-cloak x-show="editing" class="p-4">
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