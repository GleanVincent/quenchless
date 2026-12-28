<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">

<head>
    @include('partials.head')
</head>

<body class="storefront-theme q-admin min-h-screen bg-[#0E0E10] text-[#F5F2EB] antialiased selection:bg-[#C9A05C] selection:text-[#0E0E10]">
    <div class="storefront-shell flex min-h-screen flex-col text-[#F5F2EB]">
        <x-storefront.navbar :solid="true" />

        <main class="mx-auto w-full min-w-0 max-w-[1440px] flex-1 overflow-x-clip px-4 pt-24 pb-12 sm:px-6 sm:pt-28 lg:px-8">
            {{ $slot }}
        </main>

        <x-storefront.footer :compact="true" />
    </div>

    @fluxScripts
</body>

</html>
