<?php
use App\Resurces\icons\Icon;
?>
<div class="grid grid-cols-2 gap-10 mb-40">
    <div>
        <a href="/catalog/interior" class="group transition-all duration-700 ease-in-out relative" wire:navigate>
            <div class="grid grid-cols-2 place-items-stretch aspect-3/2 p-10 bg-light-green/40">
                <div>
                    <h5 class="text-gray text-xl">Украшение интерьера</h5>
                    <h3 class="text-green text-5xl font-bold transition-colors duration-700 ease-in-out group-hover:text-black">Картины</h3>                            
                </div>
                <div>
                    <img src="/image/interior.png" class="opacity-25 group-hover:opacity-50 transition duration-700 ease-in-out w-[550px] absolute -right-1 top-0" alt="Украшение интерьера" />
                </div>
                <div></div>
                <div class="flex self-end justify-end text-black transition-all duration-700 ease-in-out group-hover:text-green scale-none group-hover:scale-125 ml-0 group-hover:ml-40">
                    <?=Icon::arrowUpRight(50);?>
                </div>
            </div>                
        </a>
    </div>        
    <div>
        <a href="/catalog/walls" class="group transition-all duration-700 ease-in-out relative" wire:navigate>
            <div class="grid grid-cols-2 place-content-between aspect-3/2 p-10 bg-light-green/40">
                <div>
                    <h5 class="text-gray text-xl">Стиль</h5>
                    <h3 class="text-green text-5xl font-bold transition-colors duration-700 ease-in-out group-hover:text-black">Оформление стен</h3>                            
                </div>
                <div>
                    <img src="/image/walls.png" class="opacity-25 group-hover:opacity-50 transition duration-700 ease-in-out w-[500px] absolute -right-1 top-0" alt="Украшение интерьера" />
                </div>
                <div></div>
                <div class="flex justify-end text-black transition-all duration-700 ease-in-out group-hover:text-green scale-none group-hover:scale-125 ml-0 group-hover:ml-40">
                    <?=Icon::arrowUpRight(50);?>
                </div>
            </div>                
        </a>
    </div>
</div>