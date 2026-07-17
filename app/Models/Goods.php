<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;


class Goods extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'article',
        'barcode',            
        'title',
        'description',
        'metadata',
        'image',
        'age',
        'quantity',
        'due_pay',
        'price',
        'sale',
        'promo',
        'event_datetime',
        'type',
        'duration',
        'status',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public static function getEventDate(string|null $date)
    {
        if ($date === null || $date === '0000-00-00 00:00:00') return 'Дата не указана';
        try {
            return Carbon::parse($date)->format('d.m.Y');
        } catch (\Exception $e) {
            return 'Дата не указана';
        }
    }

    public static function getEventTime(string|null $time)
    {
        if ($time === null || $time === '0000-00-00 00:00:00') return 'Время не указано';
        try {
            return Carbon::parse($time)->format('H:i');
        } catch (\Exception $e) {
            return 'Время не указано';
        }
    }

    public static function getStatusText()
    {
        return [
            '1' => 'скоро',
            '2' => 'проходит сейчас',
            '3' => 'завершён',
            '4' => 'отменено'
        ];
    }


    public static function getTypeMarket()
    {
        return [
            'product' => 'Товары',
            'service' => 'Услуги'
        ];
    }


    public static function getAge()
    {
        return [
            'adults' => 'Взрослые',
            'children' => 'Детские'
        ];
    }


    public static function getAgeMs()
    {
        return [
            'adults' => 'Для взрослых',
            'children' => 'Для Детей'
        ];
    }
}
