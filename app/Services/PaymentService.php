<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Goods;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Обработка успешной оплаты заказа.
     * @param string $uuid UUID заказа
     * @return bool
     */
    public function completeOrder(string $uuid): bool
    {
        return DB::transaction(function () use ($uuid) {
            $order = Order::where('uuid', $uuid)->lockForUpdate()->first();
            if (!$order) return false;
            if ($order->status == 3) return true;
            $order->update(['status' => 3]);
            Goods::where('metadata', $order->service_id)->decrement('quantity', 1);
            return true;
        });
    }
}