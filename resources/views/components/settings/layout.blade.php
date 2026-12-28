<div class="mx-auto flex w-full max-w-4xl flex-col items-start gap-6 md:flex-row md:gap-10">
    <nav aria-label="Navigasi pengaturan" class="flex w-full gap-2 border-b border-white/[0.08] pb-4 md:w-52 md:flex-col md:border-b-0 md:pb-0">
        <a href="{{ route('settings.profile') }}" wire:navigate
            class="rounded-lg border px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('settings.profile') ? 'border-[#C9A05C]/35 bg-[#C9A05C]/12 text-[#DFBA78]' : 'border-transparent text-[#9E9A92] hover:bg-white/[0.04] hover:text-[#F5F2EB]' }}">
            Profil
        </a>
        <a href="{{ route('settings.password') }}" wire:navigate
            class="rounded-lg border px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('settings.password') ? 'border-[#C9A05C]/35 bg-[#C9A05C]/12 text-[#DFBA78]' : 'border-transparent text-[#9E9A92] hover:bg-white/[0.04] hover:text-[#F5F2EB]' }}">
            Kata Sandi
        </a>
    </nav>

    <div class="w-full flex-1 rounded-xl border border-white/[0.09] bg-[#141417] p-5 sm:p-7">
        <div class="border-b border-white/[0.08] pb-4">
            <h2 class="q-admin-serif text-lg font-semibold text-[#F5F2EB]">{{ $heading ?? '' }}</h2>
            <p class="mt-1 text-xs text-[#9E9A92]">{{ $subheading ?? '' }}</p>
        </div>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
