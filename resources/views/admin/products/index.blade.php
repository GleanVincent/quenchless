<x-layouts.app>
    @php
        $hasActiveFilter = $search !== '' || $activeCategory !== '' || $onlyFeatured || $onlyDraft;
        $buildFilterUrl = static function (array $overrides = []) use ($search, $activeCategory, $onlyFeatured, $onlyDraft): string {
            $params = array_merge([
                'q' => $search !== '' ? $search : null,
                'kategori' => $activeCategory !== '' ? $activeCategory : null,
                'unggulan' => $onlyFeatured ? '1' : null,
                'draft' => $onlyDraft ? '1' : null,
            ], $overrides);

            $params = array_filter($params, static fn ($value) => $value !== null && $value !== '');

            return route('admin.products.index', $params);
        };
    @endphp

    <div
        x-data="{
            deleteModalOpen: false,
            deleting: false,
            deleteTarget: { name: '', category: '', price: '', image: '', url: '' },
            openDeleteModal(product) {
                this.deleteTarget = product;
                this.deleting = false;
                this.deleteModalOpen = true;
            },
            closeDeleteModal() {
                if (this.deleting) return;
                this.deleteModalOpen = false;
            }
        }"
        x-on:keydown.escape.window="deleteModalOpen && closeDeleteModal()"
        class="mx-auto flex w-full min-w-0 max-w-[1440px] flex-col gap-6 pb-8 sm:gap-7"
    >
        {{-- Masthead Editorial Panel Kelola Produk --}}
        <header class="flex flex-col gap-5 border-b border-white/[0.08] pb-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-[#9E9A92]">
                    <a href="{{ route('admin.dashboard') }}" class="transition hover:text-[#DFBA78]">Profil toko</a>
                    <span class="text-white/25" aria-hidden="true">/</span>
                    <span class="text-[#DFBA78]">Produk</span>
                </nav>

                <div class="mt-2.5 flex flex-wrap items-baseline gap-x-4 gap-y-1">
                    <h1 class="q-admin-serif text-2xl font-semibold tracking-tight text-[#F5F2EB] sm:text-[2rem]">
                        Kelola Produk
                    </h1>
                    <span class="text-xs font-medium tabular-nums text-[#9E9A92]">
                        {{ $totalProducts }} produk · {{ $featuredCount }} unggulan
                        @if ($draftCount > 0)
                            · {{ $draftCount }} draft
                        @endif
                    </span>
                </div>

                <p class="mt-1.5 max-w-2xl text-sm text-[#9E9A92]">
                    Atur koleksi instrumen, foto galeri, harga, dan stok yang tampil di katalog publik Quenchless Music.
                </p>
            </div>

            {{-- Pencarian Hairline Selaras dengan Katalog Publik --}}
            <form action="{{ route('admin.products.index') }}" method="GET"
                class="flex w-full items-center gap-2.5 lg:w-auto lg:min-w-[340px]">
                @if ($activeCategory !== '')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                @if ($onlyFeatured)
                    <input type="hidden" name="unggulan" value="1">
                @endif
                @if ($onlyDraft)
                    <input type="hidden" name="draft" value="1">
                @endif

                <label class="sr-only" for="product-search">Cari produk</label>
                <div class="relative flex min-w-0 flex-1 items-center border-b border-white/15 pb-1 transition focus-within:border-[#C9A05C]">
                    <flux:icon name="magnifying-glass" class="mr-2 size-4 shrink-0 text-[#9E9A92]" />
                    <input id="product-search" name="q" value="{{ $search }}" type="search"
                        placeholder="Cari nama, jenis, atau kategori..."
                        class="min-h-9 w-full min-w-0 bg-transparent text-sm text-[#F5F2EB] placeholder:text-[#6F6B64] focus:outline-none">
                    @if ($search !== '')
                        <a href="{{ $buildFilterUrl(['q' => null]) }}" title="Hapus pencarian"
                            aria-label="Hapus pencarian"
                            class="ml-1.5 flex size-6 shrink-0 items-center justify-center rounded-full text-[#9E9A92] transition hover:bg-white/10 hover:text-[#F5F2EB]">
                            <flux:icon name="x-mark" class="size-3.5" />
                        </a>
                    @endif
                </div>

                <button type="submit"
                    class="min-h-9 shrink-0 rounded-lg border border-white/12 bg-[#141417] px-4 text-xs font-medium text-[#F5F2EB] transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]">
                    Cari
                </button>
            </form>
        </header>

        @if (session('status'))
            <div role="status"
                class="flex items-center justify-between gap-3 rounded-xl border border-emerald-400/25 bg-emerald-950/30 px-4 py-3 text-sm text-emerald-200">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- Strip Filter Kategori & Unggulan --}}
        <div class="flex min-w-0 w-full flex-col gap-4">
            <nav aria-label="Filter kategori produk"
                class="q-admin-tabs flex w-full min-w-0 items-center gap-1 overflow-x-auto border-b border-white/[0.08]">
                <a href="{{ $buildFilterUrl(['kategori' => null, 'unggulan' => null, 'draft' => null]) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 border-b-2 px-3 py-2.5 text-xs font-medium transition sm:text-[13px] {{ $activeCategory === '' && ! $onlyFeatured && ! $onlyDraft ? 'border-[#C9A05C] text-[#DFBA78]' : 'border-transparent text-[#9E9A92] hover:text-[#F5F2EB]' }}">
                    <span>Semua</span>
                    <span class="text-[11px] tabular-nums opacity-70">{{ $totalProducts }}</span>
                </a>

                @foreach ($categories as $slug => $label)
                    @php
                        $count = $categoryCounts[$slug] ?? 0;
                        $isActive = $activeCategory === $slug && ! $onlyFeatured && ! $onlyDraft;
                    @endphp
                    <a href="{{ $buildFilterUrl(['kategori' => $slug, 'unggulan' => null, 'draft' => null]) }}"
                        class="inline-flex shrink-0 items-center gap-1.5 border-b-2 px-3 py-2.5 text-xs font-medium transition sm:text-[13px] {{ $isActive ? 'border-[#C9A05C] text-[#DFBA78]' : 'border-transparent text-[#9E9A92] hover:text-[#F5F2EB]' }}">
                        <span>{{ $label }}</span>
                        <span class="text-[11px] tabular-nums opacity-65">{{ $count }}</span>
                    </a>
                @endforeach

                <span class="mx-1.5 h-3.5 w-px shrink-0 bg-white/10" aria-hidden="true"></span>

                <a href="{{ $buildFilterUrl(['unggulan' => $onlyFeatured ? null : '1', 'draft' => null]) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 border-b-2 px-3 py-2.5 text-xs font-medium transition sm:text-[13px] {{ $onlyFeatured ? 'border-[#C9A05C] text-[#DFBA78]' : 'border-transparent text-[#9E9A92] hover:text-[#DFBA78]' }}">
                    <flux:icon name="star" class="size-3.5 {{ $onlyFeatured ? 'fill-current text-[#DFBA78]' : 'text-[#C9A05C]/80' }}" />
                    <span>Unggulan</span>
                    <span class="text-[11px] tabular-nums opacity-70">{{ $featuredCount }}</span>
                </a>

                <a href="{{ $buildFilterUrl(['draft' => $onlyDraft ? null : '1', 'unggulan' => null]) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 border-b-2 px-3 py-2.5 text-xs font-medium transition sm:text-[13px] {{ $onlyDraft ? 'border-[#C9A05C] text-[#DFBA78]' : 'border-transparent text-[#9E9A92] hover:text-[#F5F2EB]' }}">
                    <flux:icon name="eye-slash" class="size-3.5 {{ $onlyDraft ? 'text-[#DFBA78]' : 'text-[#9E9A92]' }}" />
                    <span>Draft</span>
                    <span class="text-[11px] tabular-nums opacity-70">{{ $draftCount }}</span>
                </a>
            </nav>

            {{-- Panel Tambah Produk (Obsidian & Brushed Brass, responsif penuh di HP & desktop) --}}
            <details @if (old('_product_form') === 'new-product') open @endif
                class="group overflow-hidden rounded-xl border border-[#C9A05C]/30 bg-[#141417] transition-colors hover:border-[#C9A05C]/50">
                <summary
                    class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3.5 transition hover:bg-white/[0.02] sm:px-5 sm:py-4">
                    <span class="flex items-center gap-3.5">
                        <span
                            class="q-admin-btn-gold flex size-9 shrink-0 items-center justify-center rounded-lg">
                            <flux:icon name="plus" class="size-4.5" />
                        </span>
                        <span class="text-left">
                            <span class="block text-sm font-semibold text-[#F5F2EB]">Tambah produk</span>
                            <span class="block text-xs text-[#9E9A92]">Buat kartu instrumen baru lengkap dengan foto, galeri, dan spesifikasi</span>
                        </span>
                    </span>
                    <span class="inline-flex shrink-0 items-center gap-1.5 text-xs font-medium text-[#DFBA78]">
                        <span class="hidden sm:inline group-open:hidden">Buka formulir</span>
                        <span class="hidden sm:group-open:inline">Tutup</span>
                        <flux:icon name="chevron-down" class="size-4 transition-transform duration-200 group-open:rotate-180" />
                    </span>
                </summary>
                <div class="border-t border-white/[0.08] bg-[#111114]/75 p-4 sm:p-6">
                    @include('admin.products._form', ['product' => $newProduct, 'formId' => 'new-product'])
                </div>
            </details>
        </div>

        @if ($hasActiveFilter)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#9E9A92]">
                <p>
                    Menampilkan <span class="font-semibold tabular-nums text-[#F5F2EB]">{{ $products->total() }}</span> produk
                    @if ($activeCategory !== '')
                        di kategori <span class="text-[#DFBA78]">{{ $categories[$activeCategory] }}</span>
                    @endif
                    @if ($onlyFeatured)
                        · <span class="text-[#DFBA78]">Hanya unggulan</span>
                    @endif
                    @if ($onlyDraft)
                        · <span class="text-[#DFBA78]">Hanya draft</span>
                    @endif
                    @if ($search !== '')
                        · kata kunci <span class="text-[#F5F2EB]">“{{ $search }}”</span>
                    @endif
                </p>
                <a href="{{ route('admin.products.index') }}"
                    class="font-medium text-[#DFBA78] underline decoration-[#C9A05C]/40 underline-offset-4 transition hover:text-[#F5F2EB]">
                    Reset filter
                </a>
            </div>
        @endif

        {{-- Grid Produk: 2 kolom HP, 3–5 kolom desktop; shadow-free photo + blok info obsidian & brass --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
            @forelse ($products as $product)
                @php
                    $photoCount = count($product->gallery_urls);
                @endphp
                <article id="product-{{ $product->id }}"
                    x-data="{ editing: @js(old('_product_form') === 'edit-product-' . $product->id) }"
                    x-bind:class="editing ? 'col-span-full border-[#C9A05C]/45 bg-[#141417]' : 'border-white/[0.09] bg-[#121215] hover:border-[#C9A05C]/45'"
                    class="group/card relative flex flex-col overflow-hidden rounded-xl border transition-colors duration-200">
                    <div x-show="!editing" class="flex flex-1 flex-col">
                        <div class="relative aspect-[4/5] overflow-hidden bg-[#0B0B0D]">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                class="size-full object-cover {{ $product->is_published ? '' : 'opacity-60' }}" loading="lazy">

                            <span
                                class="absolute left-2 top-2 rounded-full border border-white/10 bg-[#0E0E10]/80 px-2 py-0.5 text-[10px] font-medium text-[#F5F2EB] backdrop-blur-xs sm:px-2.5">
                                {{ $product->category_label }}
                            </span>

                            <div class="absolute right-2 top-2 flex items-center gap-1">
                                <form action="{{ route('admin.products.publish', $product) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        title="{{ $product->is_published ? 'Sembunyikan ke draft' : 'Tampilkan ke katalog publik' }}"
                                        aria-label="{{ $product->is_published ? 'Sembunyikan ' . $product->name . ' ke draft' : 'Tampilkan ' . $product->name . ' ke katalog' }}"
                                        class="flex size-7 items-center justify-center rounded-full border backdrop-blur-xs transition sm:size-8 {{ $product->is_published ? 'border-white/10 bg-[#0E0E10]/75 text-[#F5F2EB]/90 hover:border-[#C9A05C]/50 hover:text-[#DFBA78]' : 'border-amber-400/55 bg-amber-500/20 text-amber-200 hover:border-emerald-400/60 hover:bg-emerald-500/20 hover:text-emerald-200' }}">
                                        @if ($product->is_published)
                                            <flux:icon name="eye" class="size-3.5" />
                                        @else
                                            <flux:icon name="eye-slash" class="size-3.5" />
                                        @endif
                                    </button>
                                </form>

                                <form action="{{ route('admin.products.featured', $product) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        title="{{ $product->featured ? 'Hapus dari unggulan' : 'Jadikan unggulan' }}"
                                        aria-label="{{ $product->featured ? 'Hapus ' . $product->name . ' dari unggulan' : 'Jadikan ' . $product->name . ' unggulan' }}"
                                        class="flex size-7 items-center justify-center rounded-full border backdrop-blur-xs transition sm:size-8 {{ $product->featured ? 'border-[#C9A05C]/60 bg-[#0E0E10]/85 text-[#DFBA78]' : 'border-white/10 bg-[#0E0E10]/75 text-[#F5F2EB]/90 hover:border-[#C9A05C]/50 hover:text-[#DFBA78]' }}">
                                        <flux:icon name="star"
                                            class="size-3.5 {{ $product->featured ? 'fill-current' : '' }}" />
                                    </button>
                                </form>

                                <button type="button" x-on:click="editing = true" title="Ubah produk"
                                    aria-label="Ubah {{ $product->name }}"
                                    class="flex size-7 items-center justify-center rounded-full border border-white/10 bg-[#0E0E10]/75 text-[#F5F2EB]/90 backdrop-blur-xs transition hover:border-[#C9A05C] hover:bg-[#C9A05C] hover:text-[#12100C] sm:size-8">
                                    <flux:icon name="pencil-square" class="size-3.5" />
                                </button>

                                <button type="button"
                                    x-on:click="openDeleteModal({
                                        name: @js($product->name),
                                        category: @js($product->category_label),
                                        price: @js(\App\Data\ProductCatalog::formatRupiah($product->price)),
                                        image: @js($product->image_url),
                                        url: @js(route('admin.products.destroy', $product))
                                    })"
                                    title="Hapus produk" aria-label="Hapus {{ $product->name }}"
                                    class="flex size-7 items-center justify-center rounded-full border border-white/10 bg-[#0E0E10]/75 text-[#F5F2EB]/90 backdrop-blur-xs transition hover:border-red-500/70 hover:bg-red-600/90 hover:text-white sm:size-8">
                                    <flux:icon name="trash" class="size-3.5" />
                                </button>
                            </div>

                            <div class="absolute bottom-2 left-2 flex flex-wrap items-center gap-1">
                                @if (! $product->is_published)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-amber-400/45 bg-[#0E0E10]/90 px-2 py-0.5 text-[10px] font-semibold text-amber-200 backdrop-blur-xs">
                                        Draft
                                    </span>
                                @endif
                                @if ($product->featured)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-[#C9A05C]/45 bg-[#0E0E10]/85 px-2 py-0.5 text-[10px] font-medium text-[#DFBA78] backdrop-blur-xs">
                                        Unggulan
                                    </span>
                                @endif
                            </div>

                            @if ($photoCount > 1)
                                <span
                                    class="absolute bottom-2 right-2 inline-flex items-center gap-1 rounded-full border border-white/10 bg-[#0E0E10]/80 px-2 py-0.5 text-[10px] font-medium tabular-nums text-[#D8D3C8] backdrop-blur-xs">
                                    <flux:icon name="photo" class="size-3 text-[#C9A05C]" />
                                    <span>{{ $photoCount }} foto</span>
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between gap-2.5 p-2.5 sm:p-3.5">
                            <div class="space-y-1">
                                <h2 class="line-clamp-2 text-xs font-semibold leading-snug text-[#F5F2EB] transition-colors group-hover/card:text-[#DFBA78] sm:text-sm">
                                    {{ $product->name }}
                                </h2>
                                <p class="line-clamp-1 text-[11px] text-[#9E9A92] sm:text-xs">
                                    {{ $product->subtitle }}
                                </p>
                            </div>

                            <div
                                x-data="{
                                    stock: {{ (int) $product->stock }},
                                    busy: false,
                                    async adjust(delta) {
                                        if (this.busy || (delta < 0 && this.stock <= 0)) return;
                                        this.busy = true;
                                        try {
                                            const res = await fetch(@js(route('admin.products.stock', $product)), {
                                                method: 'PATCH',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': @js(csrf_token()),
                                                },
                                                body: JSON.stringify({ delta }),
                                            });
                                            if (res.ok) {
                                                const data = await res.json();
                                                this.stock = Number(data.stock);
                                            }
                                        } finally {
                                            this.busy = false;
                                        }
                                    }
                                }"
                                class="flex flex-col gap-2 border-t border-white/[0.08] pt-2.5 text-xs"
                            >
                                <span class="font-semibold tabular-nums text-[#DFBA78]">
                                    {{ \App\Data\ProductCatalog::formatRupiah($product->price) }}
                                </span>

                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="text-[11px] tabular-nums"
                                        x-bind:class="stock > 0 ? 'text-[#9E9A92]' : 'font-medium text-red-400'"
                                        x-text="stock > 0 ? 'Stok ' + stock : 'Habis'">
                                        {{ $product->stock > 0 ? 'Stok ' . $product->stock : 'Habis' }}
                                    </span>

                                    <div class="inline-flex items-center overflow-hidden rounded-lg border border-white/12 bg-[#0E0E10]">
                                        <button type="button"
                                            x-on:click="adjust(-1)"
                                            x-bind:disabled="busy || stock <= 0"
                                            title="Kurangi stok"
                                            aria-label="Kurangi stok {{ $product->name }}"
                                            class="flex h-6 w-6 items-center justify-center text-xs font-semibold text-[#D8D3C8] transition hover:bg-white/10 hover:text-[#DFBA78] disabled:cursor-not-allowed disabled:opacity-30">
                                            &minus;
                                        </button>
                                        <span class="h-3.5 w-px bg-white/10" aria-hidden="true"></span>
                                        <button type="button"
                                            x-on:click="adjust(1)"
                                            x-bind:disabled="busy"
                                            title="Tambah stok"
                                            aria-label="Tambah stok {{ $product->name }}"
                                            class="flex h-6 w-6 items-center justify-center text-xs font-semibold text-[#D8D3C8] transition hover:bg-white/10 hover:text-[#DFBA78] disabled:cursor-not-allowed disabled:opacity-30">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-cloak x-show="editing" class="flex flex-col">
                        <div class="flex items-center justify-between gap-3 border-b border-white/[0.08] bg-[#111114]/80 px-4 py-3.5 sm:px-6">
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-[#C9A05C]">Mode ubah produk</p>
                                <h2 class="q-admin-serif truncate text-lg font-semibold text-[#F5F2EB]">
                                    {{ $product->name }}
                                </h2>
                            </div>
                            <button type="button" x-on:click="editing = false" aria-label="Tutup form ubah produk"
                                class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-white/10 text-[#9E9A92] transition hover:border-white/20 hover:bg-white/5 hover:text-[#F5F2EB]">
                                <flux:icon name="x-mark" class="size-4" />
                            </button>
                        </div>
                        <div class="p-4 sm:p-6">
                            @include('admin.products._form', ['product' => $product, 'formId' => 'edit-product-' . $product->id])
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center rounded-xl border border-dashed border-white/12 bg-[#121215]/70 px-6 py-14 text-center">
                    <p class="q-admin-serif text-lg font-medium text-[#F5F2EB]">Tidak ada produk yang cocok.</p>
                    <p class="mt-1 text-xs text-[#9E9A92]">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                    @if ($hasActiveFilter)
                        <a href="{{ route('admin.products.index') }}"
                            class="mt-4 inline-flex min-h-9 items-center rounded-lg border border-[#C9A05C]/45 bg-[#C9A05C]/10 px-4 text-xs font-medium text-[#DFBA78] transition hover:bg-[#C9A05C] hover:text-[#12100C]">
                            Tampilkan semua produk
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="border-t border-white/[0.08] pt-5">
                {{ $products->links() }}
            </div>
        @endif

        {{-- Modal Konfirmasi Hapus Produk --}}
        <template x-teleport="body">
            <div x-cloak x-show="deleteModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm"
                role="dialog" aria-modal="true" aria-labelledby="delete-product-modal-title">
                <div x-show="deleteModalOpen"
                    x-on:click.outside="closeDeleteModal()"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                    class="w-full max-w-md overflow-hidden rounded-2xl border border-white/12 bg-[#141417] text-[#F5F2EB] shadow-[0_24px_70px_-15px_rgba(0,0,0,0.95)]">
                    <div class="p-6">
                        <div class="flex items-start gap-4">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-xl border border-red-500/30 bg-red-500/12 text-red-400">
                                <flux:icon name="trash" class="size-5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 id="delete-product-modal-title" class="q-admin-serif text-lg font-semibold text-[#F5F2EB]">
                                    Hapus produk ini?
                                </h3>
                                <p class="mt-1 text-xs leading-relaxed text-[#9E9A92]">
                                    Tindakan ini bersifat permanen. Data produk beserta foto utamanya dan galeri akan dihapus dari katalog.
                                </p>
                            </div>
                            <button type="button" x-on:click="closeDeleteModal()" aria-label="Tutup konfirmasi"
                                class="flex size-8 shrink-0 items-center justify-center rounded-lg text-[#9E9A92] transition hover:bg-white/5 hover:text-[#F5F2EB]">
                                <flux:icon name="x-mark" class="size-4" />
                            </button>
                        </div>

                        {{-- Pratinjau Produk yang Akan Dihapus --}}
                        <div class="mt-5 flex items-center gap-3.5 rounded-xl border border-white/[0.08] bg-[#0E0E10]/90 p-3">
                            <div class="relative aspect-[4/5] w-12 shrink-0 overflow-hidden rounded-lg border border-white/10 bg-[#121215]">
                                <img x-show="deleteTarget.image" x-bind:src="deleteTarget.image" x-bind:alt="deleteTarget.name"
                                    class="size-full object-cover">
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-[#F5F2EB]" x-text="deleteTarget.name"></p>
                                <p class="mt-0.5 text-xs text-[#9E9A92]" x-text="deleteTarget.category"></p>
                                <p class="mt-1 text-xs font-semibold tabular-nums text-[#DFBA78]" x-text="deleteTarget.price"></p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 border-t border-white/[0.08] bg-[#111114]/80 px-6 py-4">
                        <button type="button" x-on:click="closeDeleteModal()" x-bind:disabled="deleting"
                            class="min-h-10 rounded-lg border border-white/12 px-4 text-sm font-medium text-[#D8D3C8] transition hover:border-white/25 hover:bg-white/5 hover:text-[#F5F2EB] disabled:opacity-50">
                            Batal
                        </button>
                        <form x-bind:action="deleteTarget.url" method="POST" x-on:submit="deleting = true">
                            @csrf
                            @method('DELETE')
                            <button type="submit" x-bind:disabled="deleting"
                                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-red-600 px-4 text-sm font-semibold text-white transition hover:bg-red-500 disabled:opacity-60">
                                <flux:icon name="trash" class="size-4" />
                                <span x-show="!deleting">Ya, hapus produk</span>
                                <span x-cloak x-show="deleting">Menghapus...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-layouts.app>
