<div class="flex items-center gap-6 mb-10">
    <a href="/" wire:navigate>
        <img src="/image/logotype.png" alt="Logotype" class="md:w-25 w-15">
    </a> 
    <div>
        <h2 class="font-bold text-2xl">{{config('app.name')}}</h2>
        @if(isset($section))
        <a 
            href="{{$link}}" 
            wire:navigate 
            class="text-black hover:text-red no-underline hover:underline decoration-1 underline-offset-4 transition duration-500 ease-in-out"
        >
            <u>{{$section}}</u>
        </a>   
        @endif       
    </div>
</div> 