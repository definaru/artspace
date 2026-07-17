<?php
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

$file = File::get(resource_path('document/'.$data->slug.'.md'));
$content = Str::markdown($file, [
    'html_input' => 'strip', 
    'allow_unsafe_links' => false
]);

new class extends Component
{
    //
};
?>
<div>
    <div class="grid grid-cols-2 gap-10 mt-10">
        <div class="relative mr-0 md:mr-10">
            <div class="sticky top-10">
                @include('components.ui.document.logo', ['section' => 'Список документов', 'link' => '/documents'])
                <h2 class="text-5xl mb-10 font-brand">{{$title}}</h2>
            </div>
        </div>
        <div id="doc">{!! $content !!}</div>
    </div>
</div>
