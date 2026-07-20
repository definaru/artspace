<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>
<div class="relative px-8 lg:px-10 md:mt-40 mt-10">
    <div class="grid md:grid-cols-2 grid-cols-1">
        <h2 class="md:text-8xl text-5xl md:mb-10 mb-5 font-brand">Мероприятия</h2>
        <div class="flex items-center md:justify-end justify-start">
            @foreach($categories as $key => $label)
                <button 
                    wire:click="setCategory('{{ $key }}')"
                    class="px-4 py-2 transition-colors duration-200 flex-none cursor-pointer text-xl
                        @if($category === $key)
                            bg-light-green/40 text-gray font-bold
                        @else
                            font-medium text-black hover:text-gray
                        @endif
                    "
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
    <div class="grid gap-6 mb-40 md:mt-0 mt-4">
        <p>
            <span wire:loading.remove>{{$title}}</span>
            <span wire:loading>
                <span class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 animate-spin">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Ищем...
                </span>
            </span>
        </p>

        @if(empty($goods))
            <div class="text-center py-12">
                <p class="text-gray-500">Нет мастер-классов в этой категории</p>
            </div>
        @else
        <div wire:key="current-{{ $currentCategory }}">
            <livewire:ui.card-event :model="$goods" />
        </div>
        @endif
    </div>
    {{-- <div class="grid grid-cols-3 py-10 mb-40">
        <div></div>
        <div class="place-self-center">
            <button class="flex items-center gap-2 transition duration-700 ease-in-out md:bg-red bg-green text-light hover:bg-green px-4 py-2 md:px-10 md:py-4 text-base md:text-xl cursor-pointer">
                Смотреть все мероприятия
            </button>
        </div>
        <div></div>
    </div> --}}
</div>