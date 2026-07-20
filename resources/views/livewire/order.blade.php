<?php
    $product = $model['goods'][0]['title'];
	$merchantLogin = env('ROBOKASSA_LOGIN');
	$password1 = env('ROBOKASSA_PASSWORD1');
	$invId = $model['order_num'];
	$outSum = $model['price'].'.00';
	$description = 'Оплата заказа №'.$invId;
	$ExpirationDate = $model['goods'][0]['due_pay'];
	$incurrlabel = "BankCard"; // SBP 
	$culture = "ru";
	$Shp_item = $model['uuid'];
	$receipt = urlencode('{"items":[{"name": "'.$product.'","quantity":1,"sum":'.$outSum.',"tax":"none"}]}');
	$secret = "$merchantLogin:$outSum:$invId:$receipt:$password1:Shp_item=$Shp_item";
	$signature = hash('sha256', $secret);
?>
<div class="w-full grid text-left">
    {{-- @if (Auth::check())
        <p>Авторизован</p>
    @endif --}}
    <p>Перенаправление на оплату...</p>    
    <form id="robokassa-form" action="{{env('ROBOKASSA_URL')}}" method="POST">
        @csrf
        <input type="hidden" name="MerchantLogin" value="artareapro">
        <input type="hidden" name="OutSum" value="{{$outSum}}">
        <input type="hidden" name="InvId" value="{{$invId}}">
        <input type="hidden" name="Description" value="{{$description}}">
        <input type="hidden" name="SignatureValue" value="{{$signature}}">
        @if ($ExpirationDate === '')
            <input type="hidden" name="ExpirationDate" value="{{$ExpirationDate}}" />        
        @endif
        <input type="hidden" name="IncCurrLabel" value="{{$incurrlabel}}">
        <input type="hidden" name="Shp_item" value="{{$Shp_item}}">
        <input type="hidden" name="Culture" value="{{$culture}}">
        <input type="hidden" name="Email" value="{{$model['user']['email']}}">
        <input type="hidden" name="Receipt" value="{{$receipt}}">    
        <input type="hidden" name="IsTest" value="1">
    </form>
    
    {{-- <pre>{{var_dump($model)}}</pre> --}}
    <script>
        document.getElementById('robokassa-form').submit();
    </script>
</div>