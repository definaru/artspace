<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <title>{{ $title ?? config('app.name') }}</title>
        <link rel="icon" href="/image/favicon.ico" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="/build/assets/app-DspiRNtm.css" />
        <link rel="manifest" href="/build/manifest.json" />
        {{-- @vite('resources/css/app.css', 'resources/js/alpine.js') --}}
        @livewireStyles
    </head>
    <body class="selection:bg-red-500 selection:text-white">
        <div class="grid grid-rows-[auto_1fr_auto] h-screen relative">
            <div></div>
            <livewire:blocks.header />
            {{ $slot }}
            <livewire:blocks.footer />
        </div>
        
        @livewireScripts

        <script src="/build/assets/app-l0sNRNKZ.js"></script>
    </body>
</html>