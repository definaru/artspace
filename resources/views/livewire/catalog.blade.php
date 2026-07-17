<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>
<div class="px-8 lg:px-10 mt-40">
    <div class="grid">
        <div class="text-8xl mb-5 font-brand">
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