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
                <h2 class="contact">Обо мне</h2>
            </div>
        </div>
    </div>
    <div class="grid md:grid-cols-2 grid-cols-1 md:gap-20 gap-10 md:mt-40 mt-0">
        <div class="relative">
            <div class="rect">
                <img 
                    src="/image/about.jpg" 
                    class="w-full h-full object-cover relative z-10"
                    alt="Александра Прохорова" 
                />                
            </div>
        </div>
        <div>
            <div class="grid h-full grid-cols-1 content-between">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 ml-0 md:ml-9">
                    <div>
                        <h2 class="text-2xl mb-5">Меня зовут Александра Прохорова.</h2> 
                        <p>С 2012 года занималась росписью одежды и предметов быта. В 2020 году <strong>прошла обучение</strong> 
                        в школе художественной росписи Арона Оноре и получила диплом в двух направлениях:</p> 
                        <ul class="block my-5">
                            <li><strong><u>художник интерьерных картин</u></strong></li> 
                            <li><strong><u>художник по росписи стен.</u></strong></li>
                        </ul>       
                        <p>
                            С тех пор я <strong>преображаю пространство</strong>, 
                            передаю эмоции через краски, 
                            создаю шедевры живописи прямо у людей дома!
                        </p>    
                        <p><br/></p>
                        <p>
                            В процессе своей творческой карьеры в 2023 году участвовала 
                            в международной выставке Be Art World в Нью Йорке, 
                            где её работа «Высота» вошла в десятку лучших работ.
                        </p>
                    </div>
                    <div>
                        <p>
                            Мои картины находятся в частных коллекциях в Москве и Испании, в коллекциях некоторых финансовых компаний, 
                            а также представлены на стенах в малом бизнесе.
                        </p>
                        <p><br/></p>
                        <p>
                            В 2026 году я решила открыть собственное пространство для творчества и вдохновения - АРТерия Спейс. 
                            Это место, созданное для проведения мастер-классов, творческих встреч и мероприятий, 
                            где каждый сможет прикоснуться к искусству, раскрыть свой потенциал и провести время в теплой, 
                            дружелюбной атмосфере. 
                            <br/>
                            <br/>
                            АРТерия Спейс стало естественным продолжением моего творческого пути и 
                            желанием делиться искусством не только через свои работы, но и через живое общение и совместное творчество.
                        </p> 
                            
                        {{-- <strong class="block my-10">Хотите заказать роспись стен?</strong>
                        

                        <a href="/portfolio/walls" class="flex justify-center items-center gap-2 transition duration-700 ease-in-out bg-green text-light hover:bg-black px-4 py-2 md:px-10 md:py-4 text-base md:text-xl">
                            Сделать эскиз
                        </a> --}}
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