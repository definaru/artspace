<?php
namespace App\Livewire\Ui;
use Livewire\Component;

class Badge extends Component
{
    /** @var array */
    public $status;

    public function render()
    {
        return view('livewire.components.ui.badge', ['status' => $this->status]);
    }    
}
