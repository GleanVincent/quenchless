<x-layouts.app>
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-6">
        <header class="space-y-2">
            <p class="text-xs font-semibold tracking-[0.16em] text-amber-600 dark:text-amber-300">PENGELOLAAN TOKO</p>
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-white">Profil toko</h1>
            <p class="text-sm text-neutral-600 dark:text-neutral-400">
                Perbarui informasi yang dilihat pengunjung di beranda dan saat menghubungi toko.
            </p>
        </header>

        @if (session('status'))
            <p role="status"
                class="rounded-md border border-emerald-700/40 bg-emerald-950/30 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300">
                {{ session('status') }}</p>
        @endif

        <section
            class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-950 sm:p-7">
            <div class="mb-5">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Informasi publik</h2>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Pastikan deskripsi dan nomor kontak selalu terbaru.</p>
            </div>

            <form action="{{ route('admin.store-profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="store-description"
                        class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Tentang toko</label>
                    <textarea id="store-description" name="description" rows="5" required maxlength="2000"
                        class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">{{ old('description', $storeProfile->description) }}</textarea>
                    <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Ceritakan toko dan layanan yang tersedia untuk pelanggan.</p>
                    @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="store-whatsapp"
                        class="mb-1.5 block text-sm font-medium text-neutral-800 dark:text-neutral-200">Nomor WhatsApp toko</label>
                    <input id="store-whatsapp" name="whatsapp_number" type="tel" inputmode="tel"
                        value="{{ old('whatsapp_number', $storeProfile->whatsapp_number) }}" required maxlength="25"
                        placeholder="+62 812-3456-7890"
                        class="w-full max-w-md rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                    <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Gunakan kode negara agar pelanggan dapat menghubungi toko, misalnya +62.
                    </p>
                    @error('whatsapp_number')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                    class="min-h-10 rounded-md bg-amber-500 px-5 text-sm font-semibold text-neutral-950 transition hover:bg-amber-400">Simpan perubahan</button>
            </form>
        </section>
    </div>
</x-layouts.app>