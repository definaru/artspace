<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts::main', ['title' => 'Обо мне'])] 
class AboutPage extends Component
{
    public function render()
    {
        return view('about');
    }
}