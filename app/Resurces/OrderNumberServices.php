<?php
namespace App\Resurces;

class OrderNumberServices
{
    public static function generate(int $id): string
    {
        $day = date('d');
        $counter = substr(time(), 5);
        $number = sprintf("%02d%02d%05d", $day, $id, $counter);
        return '00'.$number;
    }
}