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
    enctype="multipart/form-data" class="space-y-6">
    @csrf
    <input type="hidden" name="_product_form" value="{{ $formId }}">
    @if ($editing)
        @method('PUT')
    @endif

    {{-- Bagian 1: Informasi Dasar --}}
    <section class="space-y-4">
        <div class="flex items-baseline justify-between gap-2">
            <h3 class="text-xs font-semibold tracking-wide text-[#DFBA78]">Informasi dasar</h3>
            <span class="text-[11px] text-[#74706A]">Wajib diisi</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="sm:col-span-2 lg:col-span-2">
                <label for="{{ $formId }}-name"
                    class="mb-1.5 block text-xs font-medium text-[#D8D3C8]">Nama produk</label>
                <input id="{{ $formId }}-name" name="name" value="{{ $value('name', $product->name) }}" required
                    maxlength="255" placeholder="Mis. Sovereign 59 Custom"
                    class="q-admin-input">
                @if ($formState && $errors->has('name'))
                    <p class="mt-1 text-xs text-red-400">{{ $errors->first('name') }}</p>
                @endif
            </div>

            <div>
                <label for="{{ $formId }}-category"
                    class="mb-1.5 block text-xs font-medium text-[#D8D3C8]">Kategori</label>
                <select id="{{ $formId }}-category" name="category" required class="q-admin-input">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $slug => $label)
                        <option value="{{ $slug }}" @selected($value('category', $product->category) === $slug)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($formState && $errors->has('category'))
                    <p class="mt-1 text-xs text-red-400">{{ $errors->first('category') }}</p>
                @endif
            </div>

            <div>
                <label for="{{ $formId }}-subtitle"
                    class="mb-1.5 block text-xs font-medium text-[#D8D3C8]">Jenis / subtitle</label>
                <input id="{{ $formId }}-subtitle" name="subtitle" value="{{ $value('subtitle', $product->subtitle) }}"
                    required maxlength="255" placeholder="Mis. Gitar Elektrik Solid Body"
                    class="q-admin-input">
                @if ($formState && $errors->has('subtitle'))
                    <p class="mt-1 text-xs text-red-400">{{ $errors->first('subtitle') }}</p>
                @endif
            </div>

            <div>
                <label for="{{ $formId }}-price"
                    class="mb-1.5 block text-xs font-medium text-[#D8D3C8]">Harga (rupiah)</label>
                <input id="{{ $formId }}-price" name="price" type="number" min="0" step="1"
                    value="{{ $value('price', $product->price) }}" required placeholder="18500000"
                    class="q-admin-input tabular-nums">
                @if ($formState && $errors->has('price'))
                    <p class="mt-1 text-xs text-red-400">{{ $errors->first('price') }}</p>
                @endif
            </div>

            <div>
                <label for="{{ $formId }}-stock"
                    class="mb-1.5 block text-xs font-medium text-[#D8D3C8]">Stok</label>
                <input id="{{ $formId }}-stock" name="stock" type="number" min="0" step="1"
                    value="{{ $value('stock', $product->stock ?? 0) }}" required
                    class="q-admin-input tabular-nums">
                @if ($formState && $errors->has('stock'))
                    <p class="mt-1 text-xs text-red-400">{{ $errors->first('stock') }}</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Bagian 2: Foto Utama & Galeri Tambahan --}}
    <section class="grid gap-5 border-t border-white/[0.08] pt-5 lg:grid-cols-12">
        {{-- Foto Utama + Editor Foto Interaktif --}}
        <div
            x-data="productImageEditor({ initialUrl: @js($editing ? $product->image_url : null) })"
            x-on:keydown.escape.window="editorOpen && closeEditor()"
            class="space-y-3 lg:col-span-5"
        >
            <div class="flex items-center justify-between gap-2">
                <label for="{{ $formId }}-image"
                    class="block text-xs font-semibold tracking-wide text-[#DFBA78]">Foto utama produk</label>
                <span x-cloak x-show="edited"
                    class="inline-flex items-center gap-1 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-medium text-emerald-300">
                    Foto sudah diedit
                </span>
            </div>

            <div class="flex items-start gap-4 rounded-xl border border-white/[0.08] bg-[#0E0E10]/80 p-3.5">
                <div class="relative flex aspect-[4/5] w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-white/10 bg-[#121215]">
                    <template x-if="preview">
                        <img x-bind:src="preview" alt="Preview foto produk" class="size-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <flux:icon name="photo" class="size-7 text-[#6F6B64]" />
                    </template>
                </div>

                <div class="min-w-0 flex-1 space-y-2.5">
                    <input x-ref="fileInput" id="{{ $formId }}-image" name="image" type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @if (!$editing) required @endif
                        x-on:change="onFileSelected($event)"
                        class="block w-full text-xs text-[#9E9A92] file:mr-3 file:cursor-pointer file:rounded-lg file:border file:border-white/12 file:bg-[#18181C] file:px-3 file:py-2 file:text-xs file:font-medium file:text-[#F5F2EB] file:transition hover:file:border-[#C9A05C]/60 hover:file:text-[#DFBA78]">

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                            x-show="preview"
                            x-cloak
                            x-on:click="openEditor()"
                            class="inline-flex min-h-8 items-center gap-1.5 rounded-lg border border-[#C9A05C]/50 bg-[#C9A05C]/10 px-3 py-1.5 text-xs font-semibold text-[#DFBA78] transition hover:bg-[#C9A05C] hover:text-[#12100C]">
                            <flux:icon name="adjustments-horizontal" class="size-3.5" />
                            <span>Potong &amp; atur posisi</span>
                        </button>
                    </div>

                    <p class="text-[11px] leading-relaxed text-[#7E7A72]">
                        JPG, PNG, atau WebP, maks. 5 MB. Geser, zoom, atau putar foto agar pas di kartu katalog{{ $editing ? '. Kosongkan jika tidak ingin mengganti foto.' : '.' }}
                    </p>
                </div>
            </div>

            @if ($formState && $errors->has('image'))
                <p class="mt-1 text-xs text-red-400">{{ $errors->first('image') }}</p>
            @endif

            {{-- Modal Editor Foto Produk (Ringkas: geser, zoom, rasio, putar 90°) --}}
            <template x-teleport="body">
                <div x-cloak x-show="editorOpen"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-3 backdrop-blur-sm sm:p-6"
                    role="dialog" aria-modal="true" aria-label="Atur Foto Produk">
                    <div x-on:click.outside="closeEditor()"
                        class="flex max-h-[92vh] w-full max-w-xl flex-col overflow-hidden rounded-2xl border border-white/12 bg-[#111114] text-[#F5F2EB] shadow-2xl">
                        {{-- Header Modal --}}
                        <div class="flex items-center justify-between border-b border-white/[0.08] px-5 py-4">
                            <div>
                                <h3 class="q-admin-serif text-lg font-semibold text-[#F5F2EB]">Atur Foto Produk</h3>
                                <p class="mt-0.5 text-xs text-[#9E9A92]">Geser foto di kanvas, atur zoom, atau putar agar pas di bingkai.</p>
                            </div>
                            <button type="button" x-on:click="closeEditor()" aria-label="Tutup editor"
                                class="flex size-9 items-center justify-center rounded-lg border border-white/10 text-[#9E9A92] transition hover:border-white/20 hover:bg-white/5 hover:text-[#F5F2EB]">
                                <flux:icon name="x-mark" class="size-5" />
                            </button>
                        </div>

                        {{-- Body Modal --}}
                        <div class="flex flex-1 flex-col items-center gap-4 overflow-y-auto p-5">
                            {{-- Kanvas Interaktif --}}
                            <div
                                class="w-full rounded-[14px] border border-white/10 bg-[#141417] p-2 shadow-inner transition-all"
                                x-bind:class="aspectMode === 'catalog' ? 'max-w-[260px]' : 'max-w-[300px]'"
                            >
                                <div class="relative overflow-hidden rounded-[8px] border border-[#C9A05C]/55 bg-[#0B0B0D]">
                                    <canvas
                                        x-ref="editorCanvas"
                                        width="800"
                                        height="1000"
                                        x-bind:style="canvasAspectStyle"
                                        x-on:pointerdown="onPointerDown($event)"
                                        x-on:pointermove="onPointerMove($event)"
                                        x-on:pointerup="onPointerUp($event)"
                                        x-on:pointercancel="onPointerUp($event)"
                                        x-on:wheel="onWheelZoom($event)"
                                        class="block w-full touch-none cursor-grab select-none active:cursor-grabbing"
                                    ></canvas>

                                    <div x-show="loading"
                                        class="absolute inset-0 flex items-center justify-center bg-black/70 text-xs font-medium text-[#F5F2EB]">
                                        Memuat foto...
                                    </div>
                                </div>
                            </div>

                            <p x-show="errorMessage" x-text="errorMessage" class="text-center text-xs text-red-400"></p>

                            {{-- Pilihan Rasio --}}
                            <div class="flex flex-wrap items-center justify-center gap-1.5">
                                <button type="button" x-on:click="setAspectMode('catalog')"
                                    x-bind:class="aspectMode === 'catalog' ? 'border-[#C9A05C] bg-[#C9A05C]/15 text-[#DFBA78]' : 'border-white/10 bg-[#0E0E10] text-[#D8D3C8]'"
                                    class="rounded-md border px-2.5 py-1 text-xs font-medium transition hover:border-[#C9A05C]/60">
                                    Katalog (4:5)
                                </button>
                                <button type="button" x-on:click="setAspectMode('square')"
                                    x-bind:class="aspectMode === 'square' ? 'border-[#C9A05C] bg-[#C9A05C]/15 text-[#DFBA78]' : 'border-white/10 bg-[#0E0E10] text-[#D8D3C8]'"
                                    class="rounded-md border px-2.5 py-1 text-xs font-medium transition hover:border-[#C9A05C]/60">
                                    Persegi (1:1)
                                </button>
                                <button type="button" x-on:click="setAspectMode('auto')"
                                    x-bind:class="aspectMode === 'auto' ? 'border-[#C9A05C] bg-[#C9A05C]/15 text-[#DFBA78]' : 'border-white/10 bg-[#0E0E10] text-[#D8D3C8]'"
                                    class="rounded-md border px-2.5 py-1 text-xs font-medium transition hover:border-[#C9A05C]/60">
                                    Ikuti foto
                                </button>
                            </div>

                            {{-- Kontrol Zoom & Aksi Cepat --}}
                            <div class="w-full space-y-3 rounded-xl border border-white/[0.08] bg-[#0E0E10]/85 p-3.5">
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs text-[#D8D3C8]">
                                        <span>Zoom</span>
                                        <span class="tabular-nums" x-text="Math.round(zoom * 100) + '%'"></span>
                                    </div>
                                    <input type="range" min="0.4" max="2.6" step="0.02" x-model.number="zoom"
                                        class="w-full accent-[#C9A05C]">
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <button type="button" x-on:click="fitCover()"
                                            class="rounded-md border border-white/10 bg-[#141417] px-2.5 py-1.5 text-xs font-medium text-[#D8D3C8] transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]">
                                            Penuhi frame
                                        </button>
                                        <button type="button" x-on:click="fitContain()"
                                            class="rounded-md border border-white/10 bg-[#141417] px-2.5 py-1.5 text-xs font-medium text-[#D8D3C8] transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]">
                                            Tampil utuh
                                        </button>
                                        <button type="button" x-on:click="rotateBy(-90)" title="Putar kiri 90 derajat"
                                            class="rounded-md border border-white/10 bg-[#141417] px-2.5 py-1.5 text-xs font-medium text-[#D8D3C8] transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]">
                                            ↺ -90°
                                        </button>
                                        <button type="button" x-on:click="rotateBy(90)" title="Putar kanan 90 derajat"
                                            class="rounded-md border border-white/10 bg-[#141417] px-2.5 py-1.5 text-xs font-medium text-[#D8D3C8] transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78]">
                                            ↻ +90°
                                        </button>
                                    </div>

                                    <button type="button" x-on:click="resetAdjustments()"
                                        class="text-xs font-medium text-[#9E9A92] underline decoration-white/20 underline-offset-4 transition hover:text-[#DFBA78]">
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Footer Modal --}}
                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-white/[0.08] px-5 py-3.5">
                            <button type="button" x-on:click="closeEditor()"
                                class="min-h-10 rounded-lg border border-white/12 px-4 text-sm font-medium text-[#D8D3C8] transition hover:border-white/25 hover:bg-white/5 hover:text-[#F5F2EB]">
                                Batal
                            </button>
                            <button type="button" x-on:click="applyEdit()" x-bind:disabled="loading || saving"
                                class="q-admin-btn-gold min-h-10 rounded-lg px-5 text-sm font-semibold disabled:opacity-50">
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
            class="space-y-3 lg:col-span-7"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="{{ $formId }}-gallery-picker"
                    class="block text-xs font-semibold tracking-wide text-[#DFBA78]">Galeri foto tambahan (opsional)</label>
                <span class="rounded-full border border-white/10 bg-[#0E0E10] px-2.5 py-0.5 text-[11px] font-medium tabular-nums text-[#D8D3C8]"
                    x-text="totalExtraCount + ' / ' + maxExtra + ' foto tambahan'">0 / 4 foto tambahan</span>
            </div>

            <div class="space-y-3 rounded-xl border border-white/[0.08] bg-[#0E0E10]/80 p-3.5">
                <p class="text-xs text-[#9E9A92]">
                    Tambahkan hingga 4 foto sudut lain (belakang, headstock, detail body) untuk slider halaman detail.
                </p>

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
                        <div class="group relative aspect-[4/5] overflow-hidden rounded-lg border bg-[#121215]"
                            x-bind:class="item.removed ? 'border-red-500/60 opacity-45' : 'border-white/12'">
                            <img x-bind:src="item.url" alt="Foto galeri produk" class="size-full object-cover">
                            <button type="button" x-on:click="toggleRemoveExisting(index)"
                                x-bind:title="item.removed ? 'Batalkan hapus foto' : 'Hapus foto ini'"
                                class="absolute right-1.5 top-1.5 flex size-6 items-center justify-center rounded-full text-xs font-bold shadow transition"
                                x-bind:class="item.removed ? 'bg-[#C9A05C] text-[#12100C]' : 'bg-[#0E0E10]/80 text-white hover:bg-red-600'">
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
                        <div class="group relative aspect-[4/5] overflow-hidden rounded-lg border border-[#C9A05C]/60 bg-[#121215]">
                            <img x-bind:src="item.url" x-bind:alt="item.name" class="size-full object-cover">
                            <button type="button" x-on:click="removeQueued(index)" title="Hapus dari antrean"
                                class="absolute right-1.5 top-1.5 flex size-6 items-center justify-center rounded-full bg-[#0E0E10]/80 text-xs font-bold text-white shadow transition hover:bg-red-600">
                                ×
                            </button>
                            <span class="absolute inset-x-0 bottom-0 bg-[#C9A05C] py-0.5 text-center text-[10px] font-semibold text-[#12100C]">
                                Baru
                            </span>
                        </div>
                    </template>
                </div>

                {{-- Tombol tambah foto tambahan --}}
                <div class="flex flex-wrap items-center gap-3">
                    <label
                        x-bind:for="remainingSlots > 0 ? '{{ $formId }}-gallery-picker' : null"
                        x-bind:class="remainingSlots > 0 ? 'cursor-pointer border-[#C9A05C]/45 bg-[#C9A05C]/10 text-[#DFBA78] hover:bg-[#C9A05C] hover:text-[#12100C]' : 'cursor-not-allowed border-white/10 bg-white/[0.03] text-[#6F6B64]'"
                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition">
                        <flux:icon name="photo" class="size-4" />
                        <span x-text="remainingSlots > 0 ? 'Tambah foto galeri (sisa ' + remainingSlots + ')' : 'Maksimal 4 foto tambahan tercapai'">Tambah foto galeri</span>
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

                <p x-cloak x-show="limitNotice" x-text="limitNotice" class="text-xs font-medium text-[#DFBA78]"></p>

                @if ($formState && $errors->has('gallery'))
                    <p class="text-xs text-red-400">{{ $errors->first('gallery') }}</p>
                @endif
                @if ($formState)
                    @foreach ($errors->getMessages() as $field => $messages)
                        @if (str_starts_with($field, 'gallery.'))
                            <p class="text-xs text-red-400">{{ $messages[0] }}</p>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    {{-- Bagian 3: Deskripsi & Spesifikasi --}}
    <section class="space-y-5 border-t border-white/[0.08] pt-5">
        <div>
            <label for="{{ $formId }}-description"
                class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Deskripsi</label>
            <textarea id="{{ $formId }}-description" name="description" rows="4" required maxlength="5000"
                placeholder="Jelaskan karakter suara, material kayu/komponen, dan keistimewaan instrumen ini..."
                class="q-admin-input">{{ $value('description', $product->description) }}</textarea>
            @if ($formState && $errors->has('description'))
                <p class="mt-1 text-xs text-red-400">{{ $errors->first('description') }}</p>
            @endif
        </div>

        <div x-data="{ rows: @js($specRows) }" class="space-y-2.5">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h3 class="text-xs font-semibold tracking-wide text-[#DFBA78]">Spesifikasi</h3>
                <p class="text-[11px] text-[#9E9A92]">Tambahkan detail seperti pickup, material, atau ukuran.</p>
            </div>

            <template x-for="(row, index) in rows" x-bind:key="index">
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_2.25rem] items-center gap-2">
                    <label class="sr-only" x-bind:for="'{{ $formId }}-spec-' + index + '-name'">Nama spesifikasi</label>
                    <input x-bind:id="'{{ $formId }}-spec-' + index + '-name'" x-bind:name="'specs[' + index + '][name]'" x-model="row.name" maxlength="80" placeholder="Nama, mis. Pickup"
                        class="q-admin-input py-2">
                    <label class="sr-only" x-bind:for="'{{ $formId }}-spec-' + index + '-value'">Nilai spesifikasi</label>
                    <input x-bind:id="'{{ $formId }}-spec-' + index + '-value'" x-bind:name="'specs[' + index + '][value]'" x-model="row.value" maxlength="255" placeholder="Nilai, mis. Dual Alnico V"
                        class="q-admin-input py-2">
                    <button type="button" x-on:click="rows.splice(index, 1)" x-bind:disabled="rows.length === 1" title="Hapus spesifikasi" aria-label="Hapus spesifikasi"
                        class="flex size-9 items-center justify-center rounded-lg border border-white/10 text-[#9E9A92] transition hover:border-red-500/40 hover:bg-red-950/35 hover:text-red-300 disabled:cursor-not-allowed disabled:opacity-35">
                        <flux:icon name="x-mark" class="size-4" />
                    </button>
                </div>
            </template>

            <button type="button" x-on:click="rows.push({ name: '', value: '' })" x-bind:disabled="rows.length >= 12"
                class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-white/12 bg-[#0E0E10] px-3 text-xs font-medium text-[#D8D3C8] transition hover:border-[#C9A05C]/60 hover:text-[#DFBA78] disabled:opacity-40">
                <flux:icon name="plus" class="size-3.5" />
                <span>Tambah spesifikasi</span>
            </button>

            @foreach ($errors->getMessages() as $field => $messages)
                @if (str_starts_with($field, 'specs.'))
                    <p class="text-xs text-red-400">{{ $messages[0] }}</p>
                @endif
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#D8D3C8]">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1"
                    @checked((bool) $value('is_published', $editing ? $product->is_published : true))
                    class="size-4 rounded border-white/20 bg-[#0E0E10] accent-[#C9A05C] focus:ring-[#C9A05C]">
                <span>Tampilkan di katalog publik</span>
            </label>

            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#D8D3C8]">
                <input type="checkbox" name="featured" value="1" @checked($value('featured', $product->featured))
                    class="size-4 rounded border-white/20 bg-[#0E0E10] accent-[#C9A05C] focus:ring-[#C9A05C]">
                <span>Tampilkan sebagai produk unggulan</span>
            </label>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-3 border-t border-white/[0.08] pt-5">
        <button type="submit"
            class="q-admin-btn-gold min-h-10 rounded-lg px-5 text-sm font-semibold">
            {{ $editing ? 'Simpan' : 'Tambah produk' }}
        </button>
        @if ($editing)
            <button type="button" x-on:click="editing = false"
                class="min-h-10 rounded-lg border border-white/12 px-4 text-sm font-medium text-[#D8D3C8] transition hover:border-white/25 hover:bg-white/5 hover:text-[#F5F2EB]">
                Batal
            </button>
        @else
            <button type="button" x-on:click="$el.closest('details').open = false"
                class="min-h-10 rounded-lg border border-white/12 px-4 text-sm font-medium text-[#D8D3C8] transition hover:border-white/25 hover:bg-white/5 hover:text-[#F5F2EB]">
                Batal
            </button>
        @endif
    </div>
</form>
