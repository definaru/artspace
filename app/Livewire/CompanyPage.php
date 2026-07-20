<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

class CompanyPage extends Component
{
    #[Layout('layouts::main')] 
    public function render()
    {
        view()->share('title', 'О компании');
        return view('company');
    }
}