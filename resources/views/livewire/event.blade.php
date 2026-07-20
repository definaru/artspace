<?php
    use App\Models\Goods;
    use App\Resurces\services\text\Str;
    use App\Resurces\services\text\Time;
    // $id = Auth::id();
    // $link = Crypt::encrypt($id);
    $user = Auth::user();
    $image = isset($data->image) ? '/image/'.$data->image : '/image/cover-2.webp';
?>
<div class="relative px-4 lg:px-10 md:mt-40 mt-10 mb-20">
    <div class="grid md:grid-cols-3 grid-cols-1 gap-10 md:h-screen h-auto">
        <div class="grid h-full grid-cols-1 content-between">
            <div>
                <a href="{{url()->previous()}}" class="text-xl font-bold text-black hover:text-green uppercase" wire:navigate>
                    <u>Назад</u>
                </a>
                <h2 class="text-black md:text-7xl text-5xl mt-5 font-semibold">
                    {{$data->title}}
                </h2>                   
            </div>
            <div class="grid grid-cols-2 gap-4 md:mt-0 mt-10">
                <div>
                    <p class="text-xl text-gray">Дата:</p>
                    <strong class="text-2xl text-black font-bold">
                        {{Goods::getEventDate($data->event_datetime)}}
                    </strong>
                </div>
                <div>
                    <p class="text-xl text-gray">Начало:</p>
                    <strong class="text-2xl text-black font-bold">
                        {{Goods::getEventTime($data->event_datetime)}}
                    </strong>
                </div>
                <div>
                    <p class="text-xl text-gray">Продолжительность:</p>
                    <strong class="text-2xl text-black font-bold">
                        {{Time::getHourMinutes($data->duration)}}
                    </strong>
                </div>
                <div>
                    <p class="text-xl text-gray">Возраст:</p>
                    <strong class="text-2xl text-black font-bold">
                        {{Goods::getAgeMs()[$data->age]}}
                    </strong>
                </div>                
                <div>
                    <p class="text-xl text-gray">Статус:</p>
                    <strong class="text-2xl text-black font-bold capitalize">
                        {{Goods::getStatusText()[$data->status]}}
                    </strong>
                </div>
                <div>
                    <p class="text-xl text-gray">Всего осталось:</p>
                    <strong class="text-2xl text-black font-bold">
                        {{$data->quantity.' '.Str::declension($data->quantity, 'место', 'места', 'мест')}} 
                    </strong>
                </div>
            </div>
        </div>
        <div>
            <img 
                src="{{$image}}" 
                class="w-full h-full object-cover" 
                alt="Мастер-Класс по живописи" 
            />
        </div>
        <div class="grid content-start gap-6">
            <div class="flex text-2xl">
                <h2 class="text-4xl font-semibold">Цена: {{number_format($data->price, 0)}}</h2>&#160; ₽
            </div>
            <div>
                <hr class="block border-gray/10 mb-5" />
                <strong class="uppercase">Описание:</strong>
            </div>
            <div>
                <p class="text-xl text-black font-medium">
                    {{$data->description}}
                </p>                
            </div>
            <div class="grid">
                <button wire:click="placeOrder" wire:loading.attr="disabled" class="flex justify-center items-center cursor-pointer gap-2 transition duration-700 ease-in-out bg-green text-light hover:bg-black px-4 py-4 md:px-10 md:py-4 text-2xl md:text-xl">
                    <span wire:loading.remove>Записаться</span>
                    <span wire:loading>Записываем...</span>
                </button>
            </div>
        </div>
    </div>
    <div class="grid md:grid-cols-3 grid-cols-1 gap-10 md:py-20 py-0">
        <div class="md:py-0 py-5"><p>Цена указана за одну персону</p></div>
        <div class="col-span-2">
            <h2 class="text-4xl font-semibold mb-10">Дополнительно:</h2>
            <div class="grid grid-cols-2 gap-10">
                <div>
                    <p class="text-xl text-gray">Парковка:</p>
                    <strong class="md:text-2xl text-xl text-black font-bold">
                        Есть. (5 мин. хотьбы, бесплатная)
                    </strong>
                </div>
                <div>
                    <p class="text-xl text-gray">Все материалы:</p>
                    <strong class="md:text-2xl text-xl text-black font-bold">
                        Включены в стоимость.
                    </strong>
                </div>
            </div>
        </div>
    </div>
    {{-- <pre>{{var_dump($data)}}</pre>
    <pre>{{var_dump($user)}}</pre> --}}
</div>