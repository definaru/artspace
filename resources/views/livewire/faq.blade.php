<?php
    use Livewire\Component;
    use App\Resurces\icons\Icon;

    new class extends Component
    {
        //
    };
?>
<div class="relative px-8 lg:px-10 my-40">
    <div class="grid content-start grid-cols-2 gap-10">
        <div class="grid">
            <h2 class="text-8xl mb-20 font-brand">Ответы на популярные вопросы:</h2>
        
            <div x-data="{fqsFunc: null}" class="space-y-4">
                @foreach($questions as $question)
                    <div 
                        x-data="{
                            id: {{ $question['id'] }},
                            get xznzezkapn() {
                                return this.fqsFunc === this.id
                            },
                            set xznzezkapn(value) {
                                this.fqsFunc = value ? this.id : null
                            },
                        }" 
                        role="region" 
                        class="block border-b border-gray/40 pb-4 pt-4 first:pt-0 last:border-b-0 last:pb-0"
                    >
                        <h2>
                            <button 
                                type="button" 
                                x-on:click="xznzezkapn = !xznzezkapn" 
                                :aria-expanded="xznzezkapn" 
                                class="group flex w-full items-center justify-between text-left font-medium cursor-pointer"
                                :aria-expanded="xznzezkapn"
                            >
                                <h3 class="text-3xl uppercase">{{$question['title']}}</h3>
                                <svg 
                                    xmlns="http://www.w3.org/2000/svg" 
                                    class="size-5 shrink-0 transition-transform duration-200" 
                                    :class="{ 'rotate-180': xznzezkapn }"
                                    width="50" 
                                    height="50" 
                                    viewBox="0 0 24 24" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    stroke-width="2" 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round"
                                >
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                        </h2>
                        <div x-show="xznzezkapn" x-collapse>
                            <div class="bg-light-green/40 p-6 text-gray-600 w-full text-black text-xl mt-5">
                                {{ $question['answer'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>    
        </div>   
        <div class="grid content-start relative">
            <div class="grid grid-cols-2 gap-10">
                <img src="/image/photo_8_2024-11-22_01-13-50.jpg" class="h-full" alt="" />
                <div class="grid content-start">
                    <div class="grid content-start gap-3 px-4 py-2 bg-light-green/40 sticky top-22">
                        <div class="flex items-center gap-2 text-xl">
                            <span class="underline decoration-1 underline-offset-4">Не нашли что искали</span> 
                            <?=Icon::circleQuestionMark();?>
                        </div>
                        <ul class="grid gap-3 font-brand text-3xl">
                            <li><a href="/contacts" wire:navigate class="text-black hover:text-red transition duration-500 ease-in-out">Связаться с нами</a></li>
                            <li><a href="/send" wire:navigate class="text-black hover:text-red transition duration-500 ease-in-out">Написать вопрос</a></li>
                        </ul>                         
                    </div>
           
                </div>    
            </div>
        </div>         
    </div>
</div>