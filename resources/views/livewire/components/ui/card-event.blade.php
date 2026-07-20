<?php
    use App\Models\Goods;
    use App\Resurces\icons\Icon;
?>
<div class="grid gap-4">
    @foreach ($model as $item)
    <div class="border-t border-gray/20 pt-4 group">
        <div class="md:grid hidden">
            <livewire:ui.badge :status="$item->status" />
        </div>
        <div class="grid md:grid-cols-4 grid-cols-3 gap-4">
            <div class="flex gap-4 md:h-40 h-auto">
                <div class="md:hidden grid content-start flex-none">
                    <livewire:ui.badge :status="$item->status" />
                </div>
                <div class="grid gap-2 place-content-start">
                    <p class="font-semibold text-2xl">{{ Goods::getEventDate($item->event_datetime) }}</p>
                    <p class="font-medium">{{ Goods::getEventTime($item->event_datetime) }}</p>
                </div>
                <div class="overflow-hidden md:grid hidden">
                    <a href="/event/{{ $item->metadata }}" wire:navigate class="w-full h-full mx-10 grid ">
                        @if($item->image)
                        <img 
                            src="{{ $item->image }}" 
                            class="w-full h-40 object-cover border-b-gray" 
                            alt="{{ $item->title }}" 
                        />
                        @endif
                    </a>
                </div>
            </div>
            <div class="col-span-3">
                <div class="grid grid-cols-6 gap-4 place-items-stretch h-full">
                    <div class="md:col-span-2 col-span-5">
                        <a href="/event/{{ $item->metadata }}" wire:navigate>
                            <h3 class="text-4xl font-bold group-hover:text-red">
                                {{ $item->title }}
                            </h3>
                        </a>
                    </div>
                    <div class="md:col-span-3 col-span-0 md:grid hidden">
                        @if ($item->description)
                        <p class="text-xl font-medium group-hover:font-semibold">
                            {{ $item->description }}
                        </p>                            
                        @endif
                    </div>
                    <div class=" group-hover:text-green">
                        <a href="/event/{{ $item->metadata }}" wire:navigate class="grid grid-flow-col justify-items-end w-full h-full text-right">
                            {!! Icon::arrowRight(50) !!}
                        </a>
                    </div>
                </div>
            </div>
        </div>   
    </div>
    @endforeach
    {{-- <hr class="border-gray/20" /> --}}
</div>