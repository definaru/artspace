<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>{{ $title ?? 'Document'}}</title>
        <link rel="icon" href="/image/favicon.ico" />
        <link rel="stylesheet" href="/build/assets/app-DspiRNtm.css" />
        <link rel="manifest" href="/build/manifest.json" />
        {{-- @vite('resources/css/app.css', 'resources/js/alpine.js') --}}
        @livewireStyles
    </head>
    <body class="flex items-center justify-center h-screen">
        <div class="text-center">
            {{ $slot }}
        </div>
        @livewireScripts

        <script src="/build/assets/app-l0sNRNKZ.js"></script>
    </body>
</html>