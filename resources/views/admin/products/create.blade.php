<x-layouts.app>
    <div class="mx-auto w-full max-w-3xl">
        <a href="{{ route('admin.products.index') }}"
            class="text-sm text-neutral-500 hover:text-amber-600 dark:text-neutral-400 dark:hover:text-amber-300">&larr;
            Kembali ke produk</a>
        <h1 class="mt-3 text-2xl font-semibold text-neutral-900 dark:text-white">Tambah produk</h1>
        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Produk baru akan langsung tersedia di katalog
            publik.</p>
        @include('admin.products._form')
    </div>
</x-layouts.app>