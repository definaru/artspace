<?php
    use App\Resurces\QrCodeServices;
    use App\Resurces\OrderNumberServices;
    use App\Resurces\icons\BankCard;
    use Carbon\Carbon;
    Carbon::setLocale('ru');

    $date = Carbon::parse($data['created_at'])->isoformat('D MMMM Y');
    $time = Carbon::parse($data['created_at'])->format('H:i');
    $list = config('app.url').'/admin/ticket/'.$model["uuid"];
?>
{{-- <pre>{{var_dump($data)}}</pre> --}}
<div class="grid gap-4 bg-[#fff] pt-6 w-90 rounded">
    <p class="text-5xl">🎉</p>
    <h2 class="text-black text-xl font-semibold">Ваш билет успешно оформлен</h2>
    <h2 class="text-2xl font-bold text-green">
        "{{$data['goods'][0]['title']}}"
    </h2>

    <div class="flex relative items-center">
        <div class="rounded-full bg-light w-8 h8 text-light absolute -left-5">.</div>
        <div class="flex-1"><hr class="border-green border-dashed mx-6" /></div>
        <div class="rounded-full bg-light w-8 h8 text-light absolute -right-5">.</div>
    </div>
    
    <div class="grid grid-cols-2 gap-4 px-6">
        <div class="text-left">
            <p class="text-gray">ID БИЛЕТА</p>
            <p class="font-bold">#{{ $data['order_num'] }}</p>
        </div>
        <div class="text-right">
            <p class="text-gray">СУММА</p>
            <p class="font-bold">{{number_format($data['price'], 0)}} ₽</p>
        </div>
        <div class="col-span-2 text-left">
            <p class="text-gray">ДАТА и ВРЕМЯ</p>
            <p class="font-bold">
                {{ $date}} • {{$time}}
            </p>
        </div>
        <div class="col-span-2 text-left">
            <div class="flex items-center gap-4 py-2 px-4 rounded bg-gray/5">
                <div class="w-14 px-2 py-1.5 border border-light bg-[#fff] rounded">
                    {!!BankCard::mir()!!}
                </div>
                <div class="font-bold text-black text-base">
                    <p>{{$data['user']['name']}}</p>
                    <p>•••• 5820</p>                      
                </div>
            </div>
        </div>
    </div>
    <hr class="border-2 border-light border-dashed" />
    <div class="flex justify-center mt-5">
        <div class="grid justify-items-center gap-2 bg-[#fff]">
            {!! QrCodeServices::generate($list) !!}
            Покажите билет на стойке регистрации
        </div>        
    </div>

    <div class="flex justify-center gap-4 items-center">
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
        <div class="rounded-full bg-light w-8 h-8 text-light relative -bottom-5 inset-shadow-2xs">.</div>
    </div>
{{-- <pre>{{var_dump($data)}}</pre> --}}  
</div>