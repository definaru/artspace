<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Document;

class DocumentList extends Component
{
    public $data = [];

    public function mount() 
    {     
        $this->data = Document::where('is_published', '1')->get();
    }

    #[Layout('layouts::document')]
    public function render()
    {
        view()->share('title', 'Список документов');
        return view('doc', [
            'data' => $this->data
        ]);
    }
}