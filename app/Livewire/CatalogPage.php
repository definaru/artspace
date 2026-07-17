<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;


class CatalogPage extends Component
{

    public string $href;

    public function mount(string $href = '') 
    {
        $this->href = $href;
    }

    #[Layout('layouts::main')] 
    public function render()
    {
        $catalog = $this->href === 'walls' ? 'Оформление стен' : 'Картины';
        $title = $this->href === '' ? 'Каталог' : $catalog;
        view()->share('title', $title);
        return view('catalog', ['href' => $this->href]);
    }
}