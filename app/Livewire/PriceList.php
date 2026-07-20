<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
//use App\Models\Pricelist;

class PriceList extends Component
{
    public array $data;

    public function mount() 
    {
        // ->toArray()
        $this->data = [];
        // Pricelist::where('uuid', $uuid)->latest()->first();
    }

    #[Layout('layouts::main')] 
    public function render()
    {
        view()->share('title', 'Тарифы');
        return view('pricelist', ['data' => $this->data]);
    }
}