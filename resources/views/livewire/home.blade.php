<?php
    use Livewire\Component;
    use App\Resurces\icons\Icon;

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
        <div class="bg-light-green relative top-15 z-10">
            <h1>{{config('app.name')}}</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-[25%_49%_25%] gap-2 mt-0 md:mt-70">
            <div class="hidden md:grid"></div>
            <div class="md:mt-0 mt-30">
                <div class="grid grid-flow-col md:grid-rows-3 grid-rows-1 gap-4 h-full relative">
                    <div class="md:grid hidden col-span-2 relative z-10">
                        <div class="absolute -left-18 -top-6">
                            <?=Icon::signature();?>
                        </div>
                    </div>
                    <div class="grid content-end col-span-2 row-span-2 square pb-5">
                        <ul class="grid gap-4 md:text-4xl text-base z-10">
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
                    <div class="row-span-3 grid relative -top-5 right-5">
                        <img 
                            src="/image/2025-02-22_17-21-56.jpg"
                            alt="Александра Прохорова" 
                            class="min-w-40 md:min-w-[180%] place-self-end md:absolute relative"
                        />                        
                    </div>
                </div>
            </div>
            <div class="grid justify-end">
                <p class="text-2xl">Творческое Пространство</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
            <div class="grid md:content-end content-center md:order-1 order-2">
                <div class="flex justify-start">
                    <a href="mailto:aleksaproart@gmail.com" class="group">
                        <ul class="grid gap-2 justify-end">
                            <li class="flex justify-end gap-2 items-center">
                                <span class="underline uppercase">доступна для сотрудничества</span>  
                                <?= Icon::arrowDownRight(); ?>
                            </li>
                            <li class="font-brand md:text-3xl text-xl underline decoration-2 underline-offset-4 group-hover:text-red">
                                aleksaproart@gmail.com
                            </li>
                        </ul>
                    </a>
                </div>
            </div>
            <div class="grid md:content-start content-center md:order-2 order-1 h-40 pt-3">
                <p class="md:text-xl text-base font-thin uppercase text-left md:text-center px-0 md:px-15">
                    Художник интерьерных картин.
                    Помогаю людям преображать пространство. 
                    Выпускница школы художественной росписи Арона Оноре.
                </p>
            </div>
            <div class="grid content-center md:order-3 order-3 md:py-0 py-10 md:mb-0 mb-20">
                <div class="flex justify-end">
                    <a href="/catalog/walls" wire:navigate class="px-4 py-2 bg-light-green/40 w-full md:w-auto">
                        <ul class="grid gap-2 md:justify-end">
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
