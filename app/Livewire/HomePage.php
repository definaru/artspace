<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts::main', ['title' => 'Мастер-Классы у озера'])] 
class HomePage extends Component
{
    public function render()
    {
        return view('home');
    }
}