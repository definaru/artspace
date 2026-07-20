<?php
    use App\Resurces\icons\Icon;
    $menuItems = [
        ['name' => 'Обо мне', 'href' => '/about', 'icon' => Icon::heart()],
        ['name' => 'О компании', 'href' => '/company', 'icon' => Icon::packageCheck()],
        ['name' => 'Каталог', 'href' => '/catalog', 'icon' => Icon::libraryBig()],
        ['name' => 'Мероприятия', 'href' => '/events', 'icon' => Icon::ticket()],
        ['name' => 'Контакты', 'href' => '/contacts', 'icon' => Icon::mailPlus()],
        //['name' => 'FAQ', 'href' => '/faq', 'icon' => Icon::circleQuestionMark()],
    ];
    $classes = 'text-black hover:text-red no-underline hover:underline decoration-1 underline-offset-4 transition duration-500 ease-in-out';
?>

<div class="flex items-center justify-between sticky md:fixed w-full top-0 z-20 md:px-8 px-4 py-2 font-medium bg-light">
    <div>
        <a href="/" wire:navigate>
            <img 
                src="/image/logotype.png" 
                alt="Logotype" 
                class="md:w-25 w-15" 
            />
        </a>
    </div>
    <div>
        <ul class="md:shadow-none shadow w-full justify-between md:justify-center md:px-0 md:py-0 px-5 py-3 md:bg-transparent bg-light fixed md:relative left-0 bottom-0 flex items-center gap-2 md:gap-15 text-sm md:text-2xl font-medium">
            @foreach ($menuItems as $item)
                <li>
                    <a href="{{ $item['href'] }}" wire:navigate class="{{ $currentRoute === $item['href'] ? 'font-bold text-green' : $classes }}">
                        <span class="md:hidden grid justify-center  {{$currentRoute === $item['href'] ? 'text-green' : 'text-green/50'}}">{!! $item['icon'] !!}</span>
                        {{ $item['name'] }}
                    </a>
                </li>
            @endforeach
        </ul>        
    </div>
    <div>
        <button class="flex items-center gap-2 transition duration-700 ease-in-out md:bg-red bg-green text-light hover:bg-green px-4 py-2 md:px-10 md:py-4 text-base md:text-xl cursor-pointer">
            Написать мне <?=Icon::arrowUpRight();?>
        </button>
    </div>
</div>