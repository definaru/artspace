<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Document;

class DocPage extends Component
{ 
    public Document $data;

    public function mount(string $href = '') 
    {     
        $this->data = Document::where('slug', $href)->latest()->first();
        if (!$href || !$this->data) {
            return redirect()->route('home'); // или другая страница
        }
    }

    #[Layout('layouts::document')]
    public function render()
    {
        $title = !$this->data ? 'Документ' : $this->data->title;
        view()->share('title', $title);
        return view('docs', [
            'data' => $this->data
        ]);
    }
}