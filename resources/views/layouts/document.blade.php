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
    <body class="grid grid-rows-[auto_1fr_auto] h-screen">     
        <div></div>  
        <div class="px-8 lg:px-10">
            {{ $slot }}
        </div>
        <div class="grid grid-cols-2 gap-10 py-10 px-8 lg:px-10 mt-10">
            <div>
                <p>{{date('Y')}} &copy; {{config('app.name')}} &middot; Всё права защищены.</p>
            </div>   
            <div class="text-center md:text-right">
                Записаться по телефону: 
                <a href="tel:+7(993)253-86-04" target="_blank" class="font-bold text-black hover:text-red">
                    +7 (993) 253-86-04
                </a>
            </div>         
        </div>

        @livewireScripts

        <script src="/build/assets/app-l0sNRNKZ.js"></script>
    </body>
</html>