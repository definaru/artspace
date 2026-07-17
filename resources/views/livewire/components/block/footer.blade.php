<?php 
    $href = parse_url(url()->current(), PHP_URL_PATH);
    $classLink = 'text-black hover:text-red no-underline hover:underline decoration-1 underline-offset-4 transition duration-500 ease-in-out';
?>
<div class="md:px-8 px-4 pb-10">
    <?php if($href !== null) { ?>
        <div class="bg-light-green/40 p-10">
            <div class="grid grid-cols-6 gap-4">
                <div class="col-span-3">
                    <h4 class="text-4xl font-bold font-brand">
                        У вас есть идея проекта? <br />
                        Я готова к сотрудничеству.                        
                    </h4>
                </div>
                <div class="col-span-3 text-right">
                    <p>
                        Сайт не является публичной офертой <br/>
                        согласно положениям статьи 437 ГК РФ
                    </p>
                </div>
                <div class="grid content-start gap-2 col-span-2 mt-16 mb-2">
                    <h5 class="text-xl text-gray/40">Ресурсы</h5>
                    <ul class="text-xl">
                        <li><a href="#" class="{{$classLink}}">Мерч и аксессуары</a></li>
                        <li><a href="/events" wire:navigate class="{{$classLink}}">Мастер-Классы</a></li>
                        <li><a href="/catalog/interior" wire:navigate class="{{$classLink}}">Украшение интерьера</a></li>
                        <li><a href="/catalog/walls" wire:navigate class="{{$classLink}}">Оформление стен</a></li>
                        <li><a href="/pricelist" wire:navigate class="{{$classLink}}">Тарифы</a></li>
                    </ul>
                </div>
                <div class="grid content-start gap-2 col-span-2 mt-16 mb-2">
                    <h5 class="text-xl text-gray/40">Разделы</h5>
                    <ul class="text-xl">
                        <li><a href="/about" wire:navigate class="{{$classLink}}">О нас</a></li>
                        <li><a href="/catalog" wire:navigate class="{{$classLink}}">Каталог</a></li>
                        <li><a href="/events" wire:navigate class="{{$classLink}}">Мероприятия</a></li>
                        <li><a href="/contacts" wire:navigate class="{{$classLink}}">Контакты</a></li>
                        <li><a href="/faq" wire:navigate class="{{$classLink}}">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-span-2"></div>
                <div class="col-span-2">
                    <div class="flex items-center gap-4">
                        <a 
                            href="https://t.me/arteriya_space" 
                            class="font-bold text-black hover:text-red"
                            target="_blank"
                        >
                            Telegram
                        </a>
                        <a 
                            href="https://wa.me/79037538604?text=Здравствуйте.%20Хочу%20записаться%20у%20на%20мастер-класс%20в%20АРТерия%20Спейс" 
                            class="font-bold text-black hover:text-red"
                            target="_blank"
                        >
                            WhatsApp
                        </a>
                    </div>
                </div>
                <div class="col-span-4">
                    <div class="flex justify-between">
                        <div class="flex items-center gap-4">
                            <a href="/docs/privacy" wire:navigate class="underline decoration-1 underline-offset-4">
                                Политика конфиндециальности
                            </a>
                            <a href="/docs/offer_agreement" wire:navigate class="underline decoration-1 underline-offset-4">
                                Договор оферты
                            </a>                            
                        </div>

                        <p>{{date('Y')}} &copy; {{config('app.name')}} &middot; Всё права защищены.</p>
                    </div>
                    
                </div>
            </div>
        </div>
    <?php } ?>
</div>