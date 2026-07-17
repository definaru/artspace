<?php

use Livewire\Component;
use App\Resurces\icons\Icon;

new class extends Component
{
    //
};
?>
<div class="relative px-8 lg:px-10 mt-40">
    <div class="grid grid-cols-2 gap-20 relative">
        <div class="text-8xl mb-5 font-brand col-span-2 z-10">
            <h2 class="contact">Обо мне</h2>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-20 mb-40">
        <div class="relative">
            <div class="rect">
                <img 
                    src="/image/2ac2cb6a1e1ee4659739.jpg" 
                    class="w-full h-full object-cover relative z-10"
                    alt="Александра Прохорова" 
                />                
            </div>
        </div>
        <div>
            <div class="grid h-full grid-cols-1 content-between">
                <div class="grid grid-cols-2 gap-6 ml-0 md:ml-9">
                    <div>
                        <h2 class="text-2xl mb-5">Меня зовут Александра Прохорова.</h2> 
                        <p>С 2012 года занималась росписью одежды и предметов быта. В 2020 году <strong>прошла обучение</strong> 
                        в школе художественной росписи Арона Оноре и получила диплом в двух направлениях:</p> 
                        <ul class="block my-5">
                            <li><strong><u>художник интерьерных картин</u></strong></li> 
                            <li><strong><u>художник по росписи стен.</u></strong></li>
                        </ul>       
                        <p>С тех пор я <strong>преображаю пространство</strong>, передаю эмоции через краски, 
                            создаю шедевры живописи прямо у людей дома!</p>                                           
                    </div>
                    <div>
                        <p>К своей работе я отношусь творчески, с душой. И мои <strong>клиенты всегда довольны работой</strong>, 
                            так как получают именно тот результат, который они представляли.</p> 
                            
                        <strong class="block my-10">Хотите заказать роспись стен?</strong>
                        

                        <a href="/portfolio/walls.html" class="flex justify-center items-center gap-2 transition duration-700 ease-in-out bg-green text-light hover:bg-black px-4 py-2 md:px-10 md:py-4 text-base md:text-xl">
                            Сделать эскиз
                        </a>
                    </div>

                </div>
                <div class="grid grid-cols-2">
                    <div class="flex items-end text-3xl">
                    </div>
                    <div class="flex justify-end">
                        <?=Icon::signature();?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>