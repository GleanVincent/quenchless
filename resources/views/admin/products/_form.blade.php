@php
    $editing = $product->exists;
    $formId = $formId ?? ($editing ? 'edit-product-' . $product->id : 'new-product');
    $formState = (string) old('_product_form', '') === $formId;
    $value = fn(string $field, mixed $default = null) => $formState ? old($field, $default) : $default;
    $specValues = $value('specs', $product->specs ?? []);
    $specRows = collect($specValues)->map(static function ($value, $name): array {
        return is_array($value)
            ? ['name' => (string) ($value['name'] ?? ''), 'value' => (string) ($value['value'] ?? '')]
            : ['name' => (string) $name, 'value' => (string) $value];
    })->values()->all();
    $specRows = $specRows ?: [['name' => '', 'value' => '']];
@endphp

<form action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST"
    enctype="multipart/form-data" class="space-y-4">
    @csrf
    <input type="hidden" name="_product_form" value="{{ $formId }}">
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="{{ $formId }}-name"
                class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Nama
                produk</label>
            <input id="{{ $formId }}-name" name="name" value="{{ $value('name', $product->name) }}" required
                maxlength="255"
                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
            @if ($formState && $errors->has('name'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('name') }}</p> @endif
        </div>
        <div>
            <label for="{{ $formId }}-category"
                class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Kategori</label>
            <select id="{{ $formId }}-category" name="category" required
                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $slug => $label)
                    <option value="{{ $slug }}" @selected($value('category', $product->category) === $slug)>{{ $label }}
                    </option>
                @endforeach
            </select>
            @if ($formState && $errors->has('category'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('category') }}</p> @endif
        </div>
        <div>
            <label for="{{ $formId }}-subtitle"
                class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Jenis
                / subtitle</label>
            <input id="{{ $formId }}-subtitle" name="subtitle" value="{{ $value('subtitle', $product->subtitle) }}"
                required maxlength="255"
                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
            @if ($formState && $errors->has('subtitle'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('subtitle') }}</p> @endif
        </div>
        <div>
            <label for="{{ $formId }}-price"
                class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Harga
                (rupiah)</label>
            <input id="{{ $formId }}-price" name="price" type="number" min="0" step="1"
                value="{{ $value('price', $product->price) }}" required
                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
            @if ($formState && $errors->has('price'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('price') }}</p> @endif
        </div>
        <div>
            <label for="{{ $formId }}-stock"
                class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Stok</label>
            <input id="{{ $formId }}-stock" name="stock" type="number" min="0" step="1"
                value="{{ $value('stock', $product->stock ?? 0) }}" required
                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
            @if ($formState && $errors->has('stock'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('stock') }}</p> @endif
        </div>
    </div>

    <div
        x-data="productImageEditor({ initialUrl: @js($editing ? $product->image_url : null) })"
        x-on:keydown.escape.window="editorOpen && closeEditor()"
        class="space-y-3"
    >
        <div class="flex items-center justify-between gap-2">
            <label for="{{ $formId }}-image"
                class="block text-sm font-medium text-neutral-800 dark:text-neutral-200">Foto utama produk</label>
            <span x-cloak x-show="edited"
                class="inline-flex items-center gap-1 rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:text-emerald-300">
                Foto sudah diedit
            </span>
        </div>

        <div class="flex items-start gap-4">
            <div class="relative flex aspect-[4/4.3] w-24 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-neutral-200 bg-[#121215] dark:border-neutral-800">
                <template x-if="preview">
                    <img x-bind:src="preview" alt="Preview foto produk" class="size-full object-cover">
                </template>
                <template x-if="!preview">
                    <flux:icon name="photo" class="size-7 text-neutral-400" />
                </template>
            </div>

            <div class="min-w-0 flex-1 space-y-2.5">
                <input x-ref="fileInput" id="{{ $formId }}-image" name="image" type="file"
                    accept="image/jpeg,image/png,image/webp"
                    @if (!$editing) required @endif
                    x-on:change="onFileSelected($event)"
                    class="block w-full text-sm text-neutral-700 file:mr-3 file:rounded-md file:border-0 file:bg-neutral-200 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-neutral-800 hover:file:bg-neutral-300 dark:text-neutral-300 dark:file:bg-neutral-800 dark:file:text-neutral-100 dark:hover:file:bg-neutral-700">

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                        x-show="preview"
                        x-cloak
                        x-on:click="openEditor()"
                        class="inline-flex min-h-8 items-center gap-1.5 rounded-md border border-amber-500/50 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-800 transition hover:bg-amber-500 hover:text-neutral-950 dark:text-amber-300 dark:hover:text-neutral-950">
                        <flux:icon name="adjustments-horizontal" class="size-3.5" />
                        <span>Edit &amp; potong foto</span>
                    </button>
                </div>

                <p class="text-xs text-neutral-500 dark:text-neutral-400">
                    JPG, PNG, atau WebP, maks. 5 MB. Pilih foto untuk langsung mengedit (geser, zoom, putar, atau hapus latar putih){{ $editing ? '. Kosongkan jika tidak ingin mengganti foto.' : '.' }}
                </p>
            </div>
        </div>

        @if ($formState && $errors->has('image'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('image') }}</p>
        @endif

        {{-- Modal Editor Foto Produk --}}
        <template x-teleport="body">
            <div x-cloak x-show="editorOpen"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-3 backdrop-blur-sm sm:p-6"
                role="dialog" aria-modal="true" aria-label="Editor Foto Produk">
                <div x-on:click.outside="closeEditor()"
                    class="flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-neutral-800 bg-[#111114] text-neutral-100 shadow-2xl">
                    {{-- Header Modal --}}
                    <div class="flex items-center justify-between border-b border-neutral-800 px-5 py-3.5">
                        <div>
                            <h3 class="text-base font-semibold text-white">Editor Foto Produk</h3>
                            <p class="text-xs text-neutral-400">Geser foto langsung di kanvas, atur zoom, putar, atau hapus latar putih agar menyatu dengan kartu katalog.</p>
                        </div>
                        <button type="button" x-on:click="closeEditor()" aria-label="Tutup editor"
                            class="flex size-9 items-center justify-center rounded-lg text-neutral-400 transition hover:bg-neutral-800 hover:text-white">
                            <flux:icon name="x-mark" class="size-5" />
                        </button>
                    </div>

                    {{-- Body Modal --}}
                    <div class="grid flex-1 gap-6 overflow-y-auto p-5 md:grid-cols-12">
                        {{-- Kolom Kiri: Kanvas Interaktif --}}
                        <div class="flex flex-col items-center justify-center gap-3 md:col-span-6">
                            <div class="relative w-full max-w-[340px] overflow-hidden rounded-xl border border-amber-500/35 bg-[#0B0B0D] shadow-inner">
                                <canvas
                                    x-ref="editorCanvas"
                                    width="800"
                                    height="860"
                                    x-on:pointerdown="onPointerDown($event)"
                                    x-on:pointermove="onPointerMove($event)"
                                    x-on:pointerup="onPointerUp($event)"
                                    x-on:pointercancel="onPointerUp($event)"
                                    x-on:wheel="onWheelZoom($event)"
                                    class="block aspect-[4/4.3] w-full touch-none cursor-grab select-none active:cursor-grabbing"
                                ></canvas>

                                <div x-show="loading"
                                    class="absolute inset-0 flex items-center justify-center bg-black/70 text-xs font-medium text-neutral-200">
                                    Memuat foto...
                                </div>
                            </div>

                            <p x-show="errorMessage" x-text="errorMessage" class="text-center text-xs text-red-400"></p>

                            {{-- Aksi Cepat di bawah kanvas --}}
                            <div class="flex flex-wrap items-center justify-center gap-1.5">
                                <button type="button" x-on:click="fitCover()"
                                    class="rounded-md border border-neutral-700 bg-neutral-900 px-2.5 py-1.5 text-xs font-medium text-neutral-200 transition hover:border-amber-500/60 hover:text-amber-300">
                                    Penuhi frame
                                </button>
                                <button type="button" x-on:click="fitContain()"
                                    class="rounded-md border border-neutral-700 bg-neutral-900 px-2.5 py-1.5 text-xs font-medium text-neutral-200 transition hover:border-amber-500/60 hover:text-amber-300">
                                    Tampil utuh
                                </button>
                                <button type="button" x-on:click="rotateBy(-90)" title="Putar kiri 90 derajat"
                                    class="rounded-md border border-neutral-700 bg-neutral-900 px-2.5 py-1.5 text-xs font-medium text-neutral-200 transition hover:border-amber-500/60 hover:text-amber-300">
                                    ↺ -90°
                                </button>
                                <button type="button" x-on:click="rotateBy(90)" title="Putar kanan 90 derajat"
                                    class="rounded-md border border-neutral-700 bg-neutral-900 px-2.5 py-1.5 text-xs font-medium text-neutral-200 transition hover:border-amber-500/60 hover:text-amber-300">
                                    ↻ +90°
                                </button>
                                <button type="button" x-on:click="toggleFlipH()" title="Balik horizontal"
                                    x-bind:class="flipH ? 'border-amber-500 bg-amber-500/15 text-amber-300' : 'border-neutral-700 bg-neutral-900 text-neutral-200'"
                                    class="rounded-md border px-2.5 py-1.5 text-xs font-medium transition hover:border-amber-500/60">
                                    ⇄ Balik
                                </button>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Panel Kontrol --}}
                        <div class="space-y-4 md:col-span-6">
                            {{-- Hapus Latar Putih --}}
                            <div class="rounded-xl border border-amber-500/30 bg-amber-500/[0.06] p-3.5">
                                <label class="flex cursor-pointer items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-sm font-semibold text-amber-200">Hapus latar putih otomatis</span>
                                        <span class="block text-xs text-neutral-400">Cocok untuk foto produk berlatar putih agar menyatu dengan tema gelap.</span>
                                    </div>
                                    <input type="checkbox" x-model="removeWhiteBg"
                                        class="size-4 rounded border-neutral-600 bg-neutral-900 text-amber-500 focus:ring-amber-500">
                                </label>
                                <div x-show="removeWhiteBg" x-cloak class="mt-3 space-y-1">
                                    <div class="flex items-center justify-between text-xs text-neutral-300">
                                        <span>Sensitivitas hapus latar</span>
                                        <span x-text="whiteTolerance"></span>
                                    </div>
                                    <input type="range" min="10" max="68" step="1" x-model.number="whiteTolerance"
                                        class="w-full accent-amber-500">
                                </div>
                            </div>

                            {{-- Latar Belakang --}}
                            <div class="space-y-2">
                                <span class="block text-xs font-semibold uppercase tracking-wider text-neutral-400">Latar belakang kanvas</span>
                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    <button type="button" x-on:click="bgMode = 'studio'"
                                        x-bind:class="bgMode === 'studio' ? 'border-amber-500 bg-amber-500/15 text-amber-200' : 'border-neutral-700 bg-neutral-900 text-neutral-300'"
                                        class="rounded-lg border px-2.5 py-2 text-xs font-medium transition">
                                        Studio gelap
                                    </button>
                                    <button type="button" x-on:click="bgMode = 'dark'"
                                        x-bind:class="bgMode === 'dark' ? 'border-amber-500 bg-amber-500/15 text-amber-200' : 'border-neutral-700 bg-neutral-900 text-neutral-300'"
                                        class="rounded-lg border px-2.5 py-2 text-xs font-medium transition">
                                        Hitam pekat
                                    </button>
                                    <button type="button" x-on:click="bgMode = 'white'"
                                        x-bind:class="bgMode === 'white' ? 'border-amber-500 bg-amber-500/15 text-amber-200' : 'border-neutral-700 bg-neutral-900 text-neutral-300'"
                                        class="rounded-lg border px-2.5 py-2 text-xs font-medium transition">
                                        Putih
                                    </button>
                                    <button type="button" x-on:click="bgMode = 'transparent'"
                                        x-bind:class="bgMode === 'transparent' ? 'border-amber-500 bg-amber-500/15 text-amber-200' : 'border-neutral-700 bg-neutral-900 text-neutral-300'"
                                        class="rounded-lg border px-2.5 py-2 text-xs font-medium transition">
                                        Transparan
                                    </button>
                                </div>
                            </div>

                            {{-- Zoom & Putar Halus --}}
                            <div class="space-y-3 rounded-xl border border-neutral-800 bg-neutral-950/60 p-3.5">
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs text-neutral-300">
                                        <span>Zoom</span>
                                        <span x-text="Math.round(zoom * 100) + '%'"></span>
                                    </div>
                                    <input type="range" min="0.4" max="2.6" step="0.02" x-model.number="zoom"
                                        class="w-full accent-amber-500">
                                </div>

                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs text-neutral-300">
                                        <span>Luruskan sudut</span>
                                        <span x-text="fineAngle + '°'"></span>
                                    </div>
                                    <input type="range" min="-45" max="45" step="1" x-model.number="fineAngle"
                                        class="w-full accent-amber-500">
                                </div>

                                <div class="grid grid-cols-2 gap-3 pt-1">
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-xs text-neutral-300">
                                            <span>Kecerahan</span>
                                            <span x-text="brightness + '%'"></span>
                                        </div>
                                        <input type="range" min="70" max="135" step="1" x-model.number="brightness"
                                            class="w-full accent-amber-500">
                                    </div>
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-xs text-neutral-300">
                                            <span>Kontras</span>
                                            <span x-text="contrast + '%'"></span>
                                        </div>
                                        <input type="range" min="70" max="135" step="1" x-model.number="contrast"
                                            class="w-full accent-amber-500">
                                    </div>
                                </div>
                            </div>

                            {{-- Opsi Grid & Reset --}}
                            <div class="flex items-center justify-between pt-1">
                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-neutral-300">
                                    <input type="checkbox" x-model="showGrid"
                                        class="size-3.5 rounded border-neutral-600 bg-neutral-900 text-amber-500 focus:ring-amber-500">
                                    <span>Tampilkan garis bantu</span>
                                </label>
                                <button type="button" x-on:click="resetAdjustments()"
                                    class="text-xs font-medium text-neutral-400 underline underline-offset-4 transition hover:text-amber-300">
                                    Reset ke awal
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Modal --}}
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-neutral-800 px-5 py-3.5">
                        <button type="button" x-on:click="closeEditor()"
                            class="min-h-10 rounded-lg border border-neutral-700 px-4 text-sm font-medium text-neutral-300 transition hover:bg-neutral-800 hover:text-white">
                            Batal
                        </button>
                        <button type="button" x-on:click="applyEdit()" x-bind:disabled="loading || saving"
                            class="min-h-10 rounded-lg bg-amber-500 px-5 text-sm font-semibold text-neutral-950 transition hover:bg-amber-400 disabled:opacity-50">
                            <span x-show="!saving">Terapkan foto</span>
                            <span x-cloak x-show="saving">Menyimpan...</span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Galeri Foto Tambahan (Maks. 4 foto -> total hingga 5 foto per produk) --}}
    <div
        x-data="productGalleryUploader({
            maxExtra: {{ \App\Http\Controllers\Admin\ProductController::MAX_EXTRA_GALLERY_PHOTOS }},
            existing: @js($editing ? $product->extra_gallery_items : [])
        })"
        class="space-y-3 rounded-xl border border-neutral-200 bg-neutral-50/70 p-3.5 dark:border-neutral-800 dark:bg-neutral-900/50"
    >
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <label for="{{ $formId }}-gallery-picker"
                    class="block text-sm font-medium text-neutral-800 dark:text-neutral-200">Galeri foto tambahan (opsional)</label>
                <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                    Tambahkan hingga 4 foto sudut lain (belakang, headstock, detail body) untuk slider halaman detail.
                </p>
            </div>
            <span class="rounded-full border border-neutral-300 bg-white px-2.5 py-0.5 text-[11px] font-semibold text-neutral-700 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-300"
                x-text="totalExtraCount + ' / ' + maxExtra + ' foto tambahan'"></span>
        </div>

        {{-- Input file asli yang dikirim ke server (disinkronkan via DataTransfer) --}}
        <input x-ref="galleryInput" type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" class="hidden">

        {{-- Hidden input untuk menandai foto lama yang dihapus --}}
        <template x-for="item in existing" x-bind:key="item.path">
            <template x-if="item.removed">
                <input type="hidden" name="remove_gallery[]" x-bind:value="item.path">
            </template>
        </template>

        {{-- Grid preview foto galeri (lama + baru) --}}
        <div x-show="existing.length > 0 || queued.length > 0" x-cloak class="grid grid-cols-3 gap-2.5 sm:grid-cols-4">
            {{-- Foto lama --}}
            <template x-for="(item, index) in existing" x-bind:key="item.path">
                <div class="group relative aspect-[4/4.3] overflow-hidden rounded-lg border bg-[#121215]"
                    x-bind:class="item.removed ? 'border-red-500/60 opacity-45' : 'border-neutral-300 dark:border-neutral-700'">
                    <img x-bind:src="item.url" alt="Foto galeri produk" class="size-full object-cover">
                    <button type="button" x-on:click="toggleRemoveExisting(index)"
                        x-bind:title="item.removed ? 'Batalkan hapus foto' : 'Hapus foto ini'"
                        class="absolute top-1.5 right-1.5 flex size-6 items-center justify-center rounded-full text-xs font-bold shadow transition"
                        x-bind:class="item.removed ? 'bg-amber-500 text-neutral-950' : 'bg-black/75 text-white hover:bg-red-600'">
                        <span x-text="item.removed ? '↺' : '×'"></span>
                    </button>
                    <span x-show="item.removed"
                        class="absolute inset-x-0 bottom-0 bg-red-600/90 py-0.5 text-center text-[10px] font-semibold text-white">
                        Akan dihapus
                    </span>
                </div>
            </template>

            {{-- Foto baru yang akan diunggah --}}
            <template x-for="(item, index) in queued" x-bind:key="item.id">
                <div class="group relative aspect-[4/4.3] overflow-hidden rounded-lg border border-amber-500/60 bg-[#121215]">
                    <img x-bind:src="item.url" x-bind:alt="item.name" class="size-full object-cover">
                    <button type="button" x-on:click="removeQueued(index)" title="Hapus dari antrean"
                        class="absolute top-1.5 right-1.5 flex size-6 items-center justify-center rounded-full bg-black/75 text-xs font-bold text-white shadow transition hover:bg-red-600">
                        ×
                    </button>
                    <span class="absolute inset-x-0 bottom-0 bg-amber-500/90 py-0.5 text-center text-[10px] font-semibold text-neutral-950">
                        Baru
                    </span>
                </div>
            </template>
        </div>

        {{-- Tombol tambah foto tambahan --}}
        <div class="flex flex-wrap items-center gap-3">
            <label
                x-bind:for="remainingSlots > 0 ? '{{ $formId }}-gallery-picker' : null"
                x-bind:class="remainingSlots > 0 ? 'cursor-pointer border-amber-500/50 bg-amber-500/10 text-amber-800 hover:bg-amber-500 hover:text-neutral-950 dark:text-amber-300 dark:hover:text-neutral-950' : 'cursor-not-allowed border-neutral-300 bg-neutral-200/70 text-neutral-500 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-500'"
                class="inline-flex min-h-9 items-center gap-1.5 rounded-md border px-3 py-1.5 text-xs font-semibold transition">
                <flux:icon name="photo" class="size-4" />
                <span x-text="remainingSlots > 0 ? 'Tambah foto galeri (sisa ' + remainingSlots + ')' : 'Maksimal 4 foto tambahan tercapai'"></span>
            </label>
            <input
                id="{{ $formId }}-gallery-picker"
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp"
                x-bind:disabled="remainingSlots <= 0"
                x-on:change="onFilesAdded($event); $event.target.value = ''"
                class="sr-only"
            >
        </div>

        <p x-cloak x-show="limitNotice" x-text="limitNotice" class="text-xs font-medium text-amber-700 dark:text-amber-300"></p>

        @if ($formState && $errors->has('gallery'))
            <p class="text-xs text-red-600">{{ $errors->first('gallery') }}</p>
        @endif
        @if ($formState)
            @foreach ($errors->getMessages() as $field => $messages)
                @if (str_starts_with($field, 'gallery.'))
                    <p class="text-xs text-red-600">{{ $messages[0] }}</p>
                @endif
            @endforeach
        @endif
    </div>

    <div>
        <label for="{{ $formId }}-description"
            class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Deskripsi</label>
        <textarea id="{{ $formId }}-description" name="description" rows="4" required maxlength="5000"
            class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">{{ $value('description', $product->description) }}</textarea>
        @if ($formState && $errors->has('description'))
        <p class="mt-1 text-xs text-red-600">{{ $errors->first('description') }}</p> @endif
    </div>

    <div x-data="{ rows: @js($specRows) }" class="space-y-2">
        <div>
            <h3 class="text-sm font-medium text-neutral-800 dark:text-neutral-200">Spesifikasi</h3>
            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Tambahkan detail seperti pickup, material, atau ukuran.</p>
        </div>
        <template x-for="(row, index) in rows" x-bind:key="index">
            <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)_2.5rem] items-center gap-2">
                <label class="sr-only" x-bind:for="'{{ $formId }}-spec-' + index + '-name'">Nama spesifikasi</label>
                <input x-bind:id="'{{ $formId }}-spec-' + index + '-name'" x-bind:name="'specs[' + index + '][name]'" x-model="row.name" maxlength="80" placeholder="Nama, mis. Pickup"
                    class="min-w-0 rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-500 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                <label class="sr-only" x-bind:for="'{{ $formId }}-spec-' + index + '-value'">Nilai spesifikasi</label>
                <input x-bind:id="'{{ $formId }}-spec-' + index + '-value'" x-bind:name="'specs[' + index + '][value]'" x-model="row.value" maxlength="255" placeholder="Nilai, mis. Dual Alnico V"
                    class="min-w-0 rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-500 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                <button type="button" x-on:click="rows.splice(index, 1)" x-bind:disabled="rows.length === 1" title="Hapus spesifikasi" aria-label="Hapus spesifikasi" class="flex size-9 items-center justify-center rounded-md text-neutral-500 transition hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-40 dark:hover:bg-red-950/30 dark:hover:text-red-300">
                    <flux:icon name="x-mark" class="size-4" />
                </button>
            </div>
        </template>
        <button type="button" x-on:click="rows.push({ name: '', value: '' })" x-bind:disabled="rows.length >= 12" class="inline-flex min-h-9 items-center gap-2 rounded-md border border-neutral-300 px-3 text-xs font-medium text-neutral-700 transition hover:border-amber-500 hover:text-amber-700 disabled:opacity-40 dark:border-neutral-700 dark:text-neutral-300 dark:hover:text-amber-300">
            <flux:icon name="plus" class="size-4" />
            Tambah spesifikasi
        </button>
        @foreach ($errors->getMessages() as $field => $messages)
            @if (str_starts_with($field, 'specs.')) <p class="text-xs text-red-600">{{ $messages[0] }}</p> @endif
        @endforeach
    </div>

    <label class="flex items-center gap-2 text-sm text-neutral-700 dark:text-neutral-300">
        <input type="checkbox" name="featured" value="1" @checked($value('featured', $product->featured))
            class="size-4 rounded border-neutral-300 text-amber-600 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900">
        Tampilkan sebagai produk unggulan
    </label>

    <div class="flex flex-wrap gap-3 border-t border-neutral-200 pt-4 dark:border-neutral-800">
        <button type="submit"
            class="min-h-10 rounded-md bg-amber-500 px-5 text-sm font-semibold text-neutral-950 transition hover:bg-amber-400">{{ $editing ? 'Simpan' : 'Tambah produk' }}</button>
        @if ($editing)
            <button type="button" x-on:click="editing = false" class="min-h-10 rounded-md border border-neutral-300 px-4 text-sm font-medium text-neutral-700 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800">Batal</button>
        @else
            <button type="button" x-on:click="$el.closest('details').open = false" class="min-h-10 rounded-md border border-neutral-300 px-4 text-sm font-medium text-neutral-700 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800">Batal</button>
        @endif
    </div>
</form>