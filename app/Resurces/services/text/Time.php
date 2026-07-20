<?php
namespace App\Resurces\services\text;

class Time
{
    public static function getHourMinutes(int $duration)
    {
        $hours = floor($duration / 60);
        $minutes = $duration % 60;
        if($hours > 0) {
            $time = $hours.' ч.';
        } elseif($minutes > 0) {
            $time = $minutes.' мин.';
        } elseif($hours == 0 && $minutes == 0) {
            $time = '0 мин.';
        } else {
            $time = $minutes.' мин.';
        }
        return $time;
    }
}