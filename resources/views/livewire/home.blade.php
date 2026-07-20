<?php
    use Livewire\Component;
    use App\Resurces\icons\Icon;
    $title = 'Саша Прохорова'; // config('app.name')
    $menu = [
        [
            'title' => 'Мастер-Классы',
            'link' => '/events'
        ],
        [
            'title' => 'Написание картин',
            'link' => '/catalog/interior'
        ],
        [
            'title' => 'Прайс-лист',
            'link' => '/pricelist'
        ],
    ];

    new class extends Component
    {
        //
    };
?>
<div class="relative px-4 lg:px-10">
    <div class="grid grid-rows-[auto_1fr_auto] min-h-auto md:min-h-[97vh] gap-2">
        <div class="bg-light-green relative md:top-20 top-10 z-10">
            <h1>{{$title}}</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-[25%_49%_25%] gap-2 mt-0 md:mt-70">
            <div class="hidden md:grid"></div>
            <div class="md:mt-0 mt-30">
                <div class="grid md:grid-flow-col grid-flow-row md:grid-rows-3 grid-rows-1 gap-4 h-full relative">
                    <div class="grid md:col-span-2 col-span-1 relative z-10 md:order-first order-last">
                        <div class="absolute md:-left-18 left-[40%] md:-top-6 -top-18">
                            <?=Icon::signature(360, 'w-60 md:w-auto');?>
                        </div>
                    </div>
                    <div class="grid content-end md:col-span-2 col-span-1 md:row-span-2 row-span-1 square pb-5 md:order-first order-last">
                        <ul class="grid gap-4 md:text-4xl text-2xl z-10">
                            @foreach ($menu as $item)
                                <li>
                                    <a class="group" href="{{$item['link']}}" wire:navigate>
                                        /&#160; 
                                        <span class="group-hover:text-red font-black">
                                            {{$item['title']}}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="grid relative md:row-span-3 row-span-1 md:-top-5 -top-5 md:right-5 right-0 order-first md:order-last">
                        <img 
                            src="/image/876A12091.jpg"
                            alt="Александра Прохорова" 
                            class="min-w-auto md:min-w-[200%] place-self-end md:absolute relative"
                        />                        
                    </div>
                </div>
            </div>
            <div class="grid md:justify-end justify-center">
                <p class="text-2xl">Творческое Пространство</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
            <div class="grid md:content-end content-center md:order-1 order-2">
                <div class="flex md:justify-start justify-center">
                    <a href="mailto:info@arteriya.space" class="group">
                        <ul class="grid gap-2 md:justify-end justify-center">
                            <li class="flex justify-end gap-2 items-center">
                                <span class="underline uppercase">доступна для сотрудничества</span>  
                                <span class="md:rotate-none rotate-90"><?=Icon::arrowDownRight();?></span>
                            </li>
                            <li class="font-brand md:text-3xl text-xl underline decoration-2 underline-offset-4 group-hover:text-red">
                                info@arteriya.space
                            </li>
                        </ul>
                    </a>
                </div>
            </div>
            <div class="grid md:content-start content-center md:order-2 order-1 h-40 pt-3">
                <p class="md:text-xl text-base font-thin uppercase text-center px-0 md:px-15">
                    Интерьерный художник
                    Организатор мероприятий
                    Основатель пространства АРТерия Спейс
                </p>
            </div>
            <div class="grid content-center md:order-3 order-3 md:py-0 py-10 md:mb-0 mb-20">
                <div class="flex justify-end">
                    <a href="/catalog/walls" wire:navigate class="px-4 py-2 bg-light-green/40 w-full md:w-auto">
                        <ul class="grid gap-2 md:justify-end justify-center">
                            <li class="flex justify-start gap-2 items-center">
                                <span class="uppercase">ПОСМОТРЕТЬ РАБОТЫ</span>  
                                <?= Icon::arrowDownRight(); ?>
                            </li>
                            <li class="font-brand md:text-4xl text-xl">
                                Оформление стен
                            </li>
                        </ul>
                    </a>
                </div>
            </div>
        </div>
    </div>    
</div>
