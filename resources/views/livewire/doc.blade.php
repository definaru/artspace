<?php
use Livewire\Component;

new class extends Component
{
    //
};
?>
<div>
    <div class="grid grid-cols-1 md:grid-cols-2 mt-10">
        <div>
            @include('components.ui.document.logo')
            <h2 class="text-7xl mb-10 font-brand">
                Список документов
            </h2>            
        </div>
        <div class="text-right"><p>Актуально на: {{date('d.m.Y H:i')}}</p></div>
    </div>
    <div class="grid grid-cols-1">
        <div class="grid gap-6">

            <ul class="grid gap-6 text-3xl">
                @foreach ($data as $item)
                <li>
                    <a href="/docs/{{$item->slug}}" wire:navigate class="font-bold text-black hover:text-red no-underline hover:underline">
                        {{$item->title}}
                    </a>
                </li>    
                @endforeach
            </ul>
        </div>
    </div>
</div>
