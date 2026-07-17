<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Resurces\OrderNumberServices;
use App\Models\Order;


class Ticket extends Component
{
    public string $order;
    public array $ticket;
    public Order|array $data;

    public function mount(string $uuid) 
    {
        $this->data = Order::with(['goods', 'user'])->where('uuid', $uuid)->latest()->first()->toArray();
        $this->order = OrderNumberServices::generate(5);
        $this->ticket = [
            'uuid' => $uuid,
            'order' => $this->order
        ];
    }

    #[Layout('layouts::blank')] 
    public function render()
    {
        $title = 'Номер заказа #';
        view()->share('title', $title.$this->order);
        return view('ticket', [
            'model' => $this->ticket, 
            'data' => $this->data 
        ]);
    }
}