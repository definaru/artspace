<?php
    $colorStatus = [
        '1' => 'border-red text-red',
        '2' => 'border-green bg-green text-light',
        '3' => 'border-light-green bg-light-green',
        '4' => 'border-black bg-black text-light',
    ];
    use App\Models\Goods;
?>
<div class="flex mb-4">
    <span class="border-2 px-4 font-black text-center text-2xl {{ $colorStatus[$status] }}">
        {{Goods::getStatusText()[$status]}}
    </span>    
</div>