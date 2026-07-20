<?php
use Livewire\Component;

new class extends Component
{
    //
};
?>
<div class="relative px-8 lg:px-10 mt-40">
    <div class="grid grid-cols-2">
        <h2 class="text-8xl mb-10 font-brand">Прайс лист</h2>
        <h3 class="text-2xl mb-10 font-brand">
            на услуги в студии «АРТерия Спейс»
        </h3> 
    </div>        
    <div class="grid grid-cols-1 md:grid-cols-2">
        <div class="grid gap-6">
            {{-- <ul class="grid gap-6 text-3xl">
                @foreach ($data as $item)
                <li>
                    <a href="/docs/{{$item->slug}}" wire:navigate class="font-bold text-black hover:text-red no-underline hover:underline">
                        {{$item->title}}
                    </a>
                </li>    
                @endforeach
            </ul> --}}     
        </div>
        <div class="text-right"><p>Актуально на: {{date('d.m.Y H:i')}}</p></div>
    </div>
</div>
