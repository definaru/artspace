<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'order_num',
        'customer',
        'service_id',
        'price',
        'status'        
    ];


    public static function getStatusText()
    {
        return [
            '1' => 'В ожидании',
            '2' => 'Отменён',
            '3' => 'Оплачен'
        ];
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'customer', 'id')
            ->select('id', 'name', 'email');
    }


    public function goods()
    {
        return $this->hasMany(Goods::class, 'metadata', 'service_id')
            ->select('title', 'metadata', 'price', 'quantity', 'event_datetime', 'due_pay', 'status');
    }
}
