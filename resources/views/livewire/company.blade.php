<?php

use Livewire\Component;
use App\Resurces\icons\Icon;

new class extends Component
{
    //
};
?>
<div class="relative px-8 lg:px-10 md:mt-40 mt-10">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-20 relative">
        <div class="md:text-8xl text-6xl mb-5 font-brand col-span-2 z-10">
            <div class="relative inline-block">
                <h2 class="contact">О Компании</h2>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 md:gap-20 gap-10 mb-40">
        <div class="relative">
            <div class="bg-black rect">
                <video 
                    controls 
                    poster="/video/video.gif"
                    controlsList="nodownload noremoteplayback noplaybackrate foobar" 
                    disablepictureinpicture
                    oncontextmenu="return false;" 
                    class="aspect-3/2 relative z-10 w-full h-full object-cover"
                >
                    <source src="/video/ART.area.mp4" type="video/mp4" />
                </video>
            </div>
        </div>
        <div>
            <div class="grid h-full grid-cols-1 content-between">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 ml-0 md:ml-9">
                    <h2 class="text-2xl md:mb-5 mb-1">АРТерия Спейс</h2> 
                    <div class="hidden md:grid"></div>
                    <div>
                        <p class="font-bold">
                            Это место, созданное для проведения мастер-классов, творческих встреч и мероприятий, 
                            где каждый сможет прикоснуться к искусству, раскрыть свой потенциал и провести время в теплой, 
                            дружелюбной атмосфере. 
                        </p>
                    </div>
                    <div>
                        <p>
                            АРТерия Спейс стало естественным продолжением моего творческого пути и 
                            желанием делиться искусством не только через свои работы, но и через живое общение и совместное творчество.
                        </p> 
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