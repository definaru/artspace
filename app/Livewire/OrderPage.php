<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
//use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


class OrderPage extends Component
{
    public Order|array $order = []; 

    public function mount(string $uuid)
    {
        $this->order = Order::with(['goods', 'user'])->where('service_id', $uuid)->latest()->first()->toArray();
        // if (!$this->order) {
        //     throw new NotFoundHttpException('Заказ не найден');
        // }
    }

    #[Layout('layouts::blank')] 
    public function render()
    {
        $title = $this->order ? 'Оплата заказа №'.$this->order['order_num'] : 'Заказ не найден';
        view()->share('title', $title);
        return view('order', ['model' => $this->order]);
    }
}