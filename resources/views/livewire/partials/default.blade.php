<?php
    use App\Resurces\icons\Icon;
    $catalog = [
        [
            'title' => 'Картины',
            'subtitle' => 'Украшение интерьера',
            'href' => '/catalog/interior',
            'image' => '/image/interior.png'
        ],
        [
            'title' => 'Оформление стен',
            'subtitle' => 'Стиль',
            'href' => '/catalog/walls',
            'image' => '/image/walls.png'
        ]
    ];
?>
<div class="grid md:grid-cols-2 grid-cols-1 md:gap-10 gap-6 md:mb-40 mb-6">
    @foreach ($catalog as $item)
    <div>
        <a href="{{$item['href']}}" class="group transition-all duration-700 ease-in-out relative" wire:navigate>
            <div class="grid grid-cols-2 place-items-stretch aspect-3/2 md:p-10 p-6 bg-light-green/40">
                <div class="col-span-2 md:col-span-1 md:mt-0 mt-20">
                    <h5 class="text-gray text-xl">
                        {{$item['subtitle']}}
                    </h5>
                    <h3 class="text-green text-5xl font-bold transition-colors duration-700 ease-in-out group-hover:text-black">
                        {{$item['title']}}
                    </h3>                            
                </div>
                <div>
                    <img 
                        src="{{$item['image']}}" 
                        class="opacity-25 group-hover:opacity-50 transition duration-700 ease-in-out md:w-125 w-1/2 absolute -right-1 top-0" 
                        alt="{{$item['title']}}" 
                    />
                </div>
                <div></div>
                <div class="flex col-span-2 md:col-span-1 self-end justify-end text-black transition-all duration-700 ease-in-out group-hover:text-green scale-none group-hover:scale-125 ml-0 group-hover:ml-40">
                    <?=Icon::arrowUpRight(50);?>
                </div>
            </div>                
        </a>
    </div>          
    @endforeach
    <?php /*
    <div>
        <a href="/catalog/interior" class="group transition-all duration-700 ease-in-out relative" wire:navigate>
            <div class="grid grid-cols-2 place-items-stretch aspect-3/2 p-10 bg-light-green/40">
                <div class="col-span-2 md:col-span-1 md:mt-0 mt-10">
                    <h5 class="text-gray text-xl">Украшение интерьера</h5>
                    <h3 class="text-green text-5xl font-bold transition-colors duration-700 ease-in-out group-hover:text-black">Картины</h3>                            
                </div>
                <div>
                    <img 
                        src="/image/interior.png" 
                        class="opacity-25 group-hover:opacity-50 transition duration-700 ease-in-out md:w-125 w-1/2 absolute -right-1 top-0" 
                        alt="Украшение интерьера" 
                    />
                </div>
                <div></div>
                <div class="flex col-span-2 md:col-span-1 self-end justify-end text-black transition-all duration-700 ease-in-out group-hover:text-green scale-none group-hover:scale-125 ml-0 group-hover:ml-40">
                    <?=Icon::arrowUpRight(50);?>
                </div>
            </div>                
        </a>
    </div>        
    <div>
        <a href="/catalog/walls" class="group transition-all duration-700 ease-in-out relative" wire:navigate>
            <div class="grid grid-cols-2 place-content-between aspect-3/2 p-10 bg-light-green/40">
                <div class="col-span-2 md:col-span-1 md:mt-0 mt-10">
                    <h5 class="text-gray text-xl">Стиль</h5>
                    <h3 class="text-green text-5xl font-bold transition-colors duration-700 ease-in-out group-hover:text-black">Оформление стен</h3>                            
                </div>
                <div>
                    <img 
                        src="/image/walls.png" 
                        class="opacity-25 group-hover:opacity-50 transition duration-700 ease-in-out md:w-125 w-1/2 absolute -right-1 top-0" 
                        alt="Украшение интерьера" 
                    />
                </div>
                <div></div>
                <div class="flex col-span-2 md:col-span-1 justify-end text-black transition-all duration-700 ease-in-out group-hover:text-green scale-none group-hover:scale-125 ml-0 group-hover:ml-40">
                    <?=Icon::arrowUpRight(50);?>
                </div>
            </div>                
        </a>
    </div>    
    */ ?>
    

</div>