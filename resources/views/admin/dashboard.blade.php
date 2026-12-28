<x-layouts.app>
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 pb-8 sm:gap-7">
        <header class="border-b border-white/[0.08] pb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-[#9E9A92]">
                <a href="{{ route('admin.products.index') }}" class="transition hover:text-[#DFBA78]">Kelola produk</a>
                <span class="text-white/25" aria-hidden="true">/</span>
                <span class="text-[#DFBA78]">Profil toko</span>
            </nav>

            <h1 class="q-admin-serif mt-2.5 text-2xl font-semibold tracking-tight text-[#F5F2EB] sm:text-[2rem]">
                Profil toko
            </h1>
            <p class="mt-1.5 text-sm text-[#9E9A92]">
                Perbarui deskripsi profil dan nomor WhatsApp resmi yang ditampilkan ke pengunjung Quenchless Music.
            </p>
        </header>

        @if (session('status'))
            <div role="status"
                class="rounded-xl border border-emerald-400/25 bg-emerald-950/30 px-4 py-3 text-sm text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <section class="rounded-xl border border-white/[0.09] bg-[#141417] p-5 sm:p-7">
            <div class="mb-6 border-b border-white/[0.08] pb-4">
                <h2 class="q-admin-serif text-lg font-semibold text-[#F5F2EB]">Informasi publik</h2>
                <p class="mt-1 text-xs text-[#9E9A92]">Perubahan di sini langsung diterapkan pada halaman Tentang Kami, Detail Produk, dan Hubungi.</p>
            </div>

            <form action="{{ route('admin.store-profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="store-description"
                        class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Tentang toko</label>
                    <textarea id="store-description" name="description" rows="5" required maxlength="2000"
                        class="q-admin-input">{{ old('description', $storeProfile->description) }}</textarea>
                    <p class="mt-1.5 text-xs text-[#7E7A72]">Ceritakan profil showroom, workshop, dan layanan yang tersedia untuk musisi.</p>
                    @error('description')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="store-whatsapp"
                        class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Nomor WhatsApp toko</label>
                    <input id="store-whatsapp" name="whatsapp_number" type="tel" inputmode="tel"
                        value="{{ old('whatsapp_number', $storeProfile->whatsapp_number) }}" required maxlength="25"
                        placeholder="+62 898-3747-078"
                        class="q-admin-input max-w-md tabular-nums">
                    <p class="mt-1.5 text-xs text-[#7E7A72]">Gunakan format kode negara (misalnya +62) agar tombol konsultasi WhatsApp langsung terhubung.</p>
                    @error('whatsapp_number')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-white/[0.08] pt-5">
                    <button type="submit"
                        class="q-admin-btn-gold min-h-10 rounded-lg px-5 text-sm font-semibold">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.app>
