<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use App\Resurces\OrderNumberServices;
use App\Models\Order;
use App\Models\Goods;


class Event extends Component
{
    use HasVersion4Uuids;

    public Goods $ticket;

    public function mount(string $uuid) 
    {
        $this->ticket = Goods::where('metadata', $uuid)->latest()->first();
        if (!$this->ticket) {
            abort(404, 'По вашему запросу ничего не найдено');
        }
    }

    public function placeOrder()
    {
        $id = Auth::id();
        $order = Order::create([
            'customer' => $id,
            'uuid' => $this->newUniqueId(),
            'order_num' => OrderNumberServices::generate($id),
            'service_id' => $this->ticket->metadata,
            'price' => $this->ticket->price,
            'status' => 1,
        ]);
        return redirect()->route('order', ['uuid' => $order['service_id']]);
    }

    #[Layout('layouts::main')] 
    public function render()
    {
        view()->share('title', $this->ticket->title);
        return view('event', [
            'data' => $this->ticket
        ]);
    }
}