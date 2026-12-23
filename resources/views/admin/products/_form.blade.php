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
            <label for="{{ $formId }}-slug"
                class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Slug
                URL</label>
            <input id="{{ $formId }}-slug" name="slug" value="{{ $value('slug', $product->slug) }}" required
                maxlength="180" pattern="[a-z0-9]+(-[a-z0-9]+)*"
                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
            @if ($formState && $errors->has('slug'))
            <p class="mt-1 text-xs text-red-600">{{ $errors->first('slug') }}</p> @endif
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

    <div x-data="{ preview: @js($editing ? $product->image_url : null) }" class="space-y-3">
        <label for="{{ $formId }}-image"
            class="block text-sm font-medium text-neutral-800 dark:text-neutral-200">Foto produk</label>
        <div class="flex items-center gap-4">
            <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-md bg-neutral-100 dark:bg-neutral-900">
                <template x-if="preview">
                    <img x-bind:src="preview" alt="Preview foto produk" class="size-full object-cover">
                </template>
                <template x-if="!preview">
                    <flux:icon name="photo" class="size-7 text-neutral-400" />
                </template>
            </div>
            <div class="min-w-0 flex-1">
                <input id="{{ $formId }}-image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                    @if (!$editing) required @endif
                    x-on:change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                    class="block w-full text-sm text-neutral-700 file:mr-3 file:rounded-md file:border-0 file:bg-neutral-200 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-neutral-800 hover:file:bg-neutral-300 dark:text-neutral-300 dark:file:bg-neutral-800 dark:file:text-neutral-100 dark:hover:file:bg-neutral-700">
                <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">JPG, PNG, atau WebP, maksimal 5 MB{{ $editing ? '. Kosongkan bila tidak ingin mengganti foto.' : '' }}</p>
            </div>
        </div>
        @if ($formState && $errors->has('image'))
        <p class="mt-1 text-xs text-red-600">{{ $errors->first('image') }}</p> @endif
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