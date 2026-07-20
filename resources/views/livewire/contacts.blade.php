<?php

use Livewire\Component;
use App\Resurces\icons\Icon;

new class extends Component
{
    //
};
?>
<div class="relative px-8 lg:px-10 md:mt-40 mt-10">
    <div class="grid grid-cols-2 gap-20 relative">
        <div class="md:text-8xl text-6xl mb-5 font-brand col-span-2 z-10">
            <div class="relative inline-block">
                <h2 class="contact">Контакты</h2>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-20 md:mb-40 mb-20">
        <div class="relative">
            <div class="rect">
                <img 
                    src="/image/IMG_6641.JPEG" 
                    class="w-full h-full object-cover relative z-10"
                    alt="Александра Прохорова" 
                />                
            </div>
        </div>
        <div>
            <div class="grid h-full grid-cols-1 content-between">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 ml-0 md:ml-16">
                    <?php foreach ($data as $item) { ?>
                        <div class="grid gap-1 content-start text-2xl">
                            <p class="text-gray"><?= $item['title'] ?></p>
                            <p class="text-black font-brand">
                                <a 
                                    href="<?=$item['href'] ? $item['href'] : $item['type'].':'.$item['contact'];?>" 
                                    class="hover:text-red font-black"
                                    rel="noopener noreferrer"
                                    target="_blank" 
                                >
                                    <?=$item['contact'];?>
                                </a>
                            </p>
                        </div>
                    <?php } ?>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 md:mt-0">
                    <div class="flex items-end text-3xl">
                        <div class="grid grid-cols-1 my-10 md:my-0 pt-10 md:pt-0">
                            <p>ИНН: 770701282100</p>
                            <p>ОГРН: 326774600277182</p>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <?=Icon::signature();?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 md:gap-20 gap-10 md:mb-40 mb-0">
        <div class="grid grid-cols-2">
            <p class="md:grid hidden">Актуально на: {{date('d F, Y')}}</p>
            <div class="text-3xl text-black font-medium text-left md:text-right">Режим работы:</div>
        </div>
        <div class="grid md:grid-cols-2 grid-cols-1">
            <ul class="grid gap-2 text-gray text-xl font-semibold">
                <li class="text-red flex justify-between"><span>Понедельник:</span> <span class="bg-red text-light px-3">Выходной</span></li>
                <li class="flex justify-between"><span>Вторник:</span> 11:00 - 21:00</li>
                <li class="flex justify-between"><span>Среда:</span> 11:00 - 21:00</li>
                <li class="flex justify-between"><span>Четверг:</span>11:00 - 21:00</li>
                <li class="flex justify-between"><span>Пятница:</span>11:00 - 21:00</li>
                <li class="flex justify-between"><span>Суббота:</span>11:00 - 21:00</li>
                <li class="flex justify-between"><span>Воскресение:</span> 11:00 - 18:00</li>
            </ul>
            <div class="md:grid hidden text-right">
                <p>{{config('app.name')}}</p>
            </div>
        </div>
    </div>
    <div class="mb-40 relative">
        <div class="grid md:grid-cols-2 grid-cols-1 gap-20 md:absolute bottom-0 right-0 w-full">
            <div></div>
            <div class="grid gap-3 bg-green text-light md:p-10 p-6 md:my-10 my-0 md:mr-10 mr-0 md:text-lg text-xl">
                <h3 class="text-4xl font-medium">Как добраться</h3>
                <ul class="grid gap-3">
                    <li>
                        <p class="tracking-wide font-bold">Адрес:</p>
                        <p>🏢 Москва, Измайловский проезд, 5А, помещение 31Н</p>
                    </li>
                    <li>
                        <p class="tracking-wide font-bold">Метро:</p>
                        <div class="grid md:grid-cols-3 grid-cols-1">
                            <ul>
                                <li class="flex justify-between">🔵 Измайловская <span>1,62 км</span></li>
                                <li class="flex justify-between">🔵 Партизанская <span>1,73 км</span></li>
                                <li class="flex justify-between">🔴 Измайлово <span>1,93 км</span></li>
                            </ul>
                            <div></div>
                            <div></div>
                        </div>

                    </li>
                </ul>
            </div>
        </div>
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ae30cbeaff7ec000cf1711ae0f1a72a83925dabff838aba6efe33bb24897afaea&amp;source=constructor" width="100%" height="400" frameborder="0"></iframe>
    </div>
</div>