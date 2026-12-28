<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-[#101012] text-white antialiased">
    <div class="q-auth q-auth-layout min-h-svh lg:grid lg:grid-cols-[minmax(0,1.08fr)_minmax(460px,0.92fr)]">
        <aside
            class="q-auth-stage relative flex min-h-[230px] flex-col justify-between overflow-hidden px-6 py-6 sm:px-10 sm:py-8 lg:min-h-svh lg:px-14 lg:py-11">
            <img src="{{ asset('images/placeholders/showroom.jpg') }}" alt="Interior showroom Quenchless Music"
                class="q-auth-stage-image absolute inset-0 h-full w-full object-cover" fetchpriority="high">
            <div class="q-auth-stage-wash absolute inset-0" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="q-auth-brand relative z-10 inline-flex w-fit flex-col" wire:navigate>
                <span>{{ config('quenchless.wordmark') }}</span>
                <small>{{ config('quenchless.subtitle') }}</small>
            </a>

            <div class="q-auth-stage-copy relative z-10 mt-10 max-w-xl">
                <p class="q-auth-kicker">SHOWROOM · PALEMBANG</p>
                <h1>Instrumen untuk suara yang punya cerita.</h1>
                <p>Temukan instrumen pilihan dan ruang untuk terus berkarya bersama Quenchless Music.</p>
            </div>

            <p class="q-auth-stage-foot relative z-10 hidden lg:block">{{ \App\Models\StoreProfile::current()->address }}</p>
        </aside>

        <main
            class="q-auth-main flex min-h-[calc(100svh-230px)] items-center justify-center px-6 py-10 sm:px-10 lg:min-h-svh lg:px-14">
            <div class="q-auth-main-inner w-full max-w-md">
                <a href="{{ route('home') }}" class="q-auth-back mb-9 inline-flex items-center gap-2 text-sm"
                    wire:navigate>
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke beranda
                </a>

                {{ $slot }}

                <p class="q-auth-legal mt-12 text-xs">Dengan masuk, Anda melanjutkan ke ruang akun Quenchless Music.</p>
            </div>
        </main>
    </div>
    @fluxScripts
</body>

</html>