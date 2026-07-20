<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>
<div class="px-4 lg:px-10 md:mt-40 mt-10">
    <div class="grid">
        <div class="md:text-8xl text-6xl mb-5 font-brand">
            <div class="relative inline-block">
                <h2 class="catalog">{{ $title }}</h2>
            </div>
        </div>
    </div>
    <div wire:key="catalog-content-{{ $href }}">
        @include('partials.' . ($href ?: 'default'), [
            'category' => $href
        ])
    </div>
</div>