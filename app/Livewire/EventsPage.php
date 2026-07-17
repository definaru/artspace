<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Goods;


class EventsPage extends Component
{

    public string $category = 'adults'; 
    public $goods = [];


    public function mount()
    {        
        $this->setCategory($this->category);
    }

    public function setCategory(string $category)
    {
        $this->category = $category;
        $this->goods = Goods::where('age', $category)->get();
    }   

    #[Layout('layouts::main')] 
    public function render()
    {
        $cat = $this->category === 'adults' ? 'Взрослые мастер-классы' : 'Детские мастер-классы';
        $title = $this->category == '' ? 'Мероприятия' : $cat;
        view()->share('title', $title);
        return view('events', [
            'goods' => $this->goods,
            'categories' => Goods::getAge(),
            'currentCategory' => $this->category
        ]);
    }

}