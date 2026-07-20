<?php

namespace App\Livewire\Blocks;

use Livewire\Component;

class Header extends Component
{
    public $currentRoute = '';
    
    public function mount()
    {
        $this->currentRoute = $this->getCurrentRoute();
    }
    
    public function getCurrentRoute()
    {
        $path = parse_url(url()->current(), PHP_URL_PATH);
        return $path === '/' ? '/' : $path;
    }
    
    public function render()
    {
        $this->currentRoute = $this->getCurrentRoute();
        return view('livewire.components.block.header');
    }
}