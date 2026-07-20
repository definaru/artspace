<?php
namespace App\Livewire\Ui;
use Livewire\Component;

class CardEvent extends Component
{
    /** @var array */
    public $model;
    
    // public function mount(array $model)
    // {
    //     $this->model = $model;
    // }
    
    public function render()
    {
        return view('livewire.components.ui.card-event', ['model' => $this->model]);
    }
}