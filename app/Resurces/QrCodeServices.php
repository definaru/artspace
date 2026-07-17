<?php
namespace App\Resurces;

//use Illuminate\Support\Facades\Crypt;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeServices
{
    public static function generate(string $data): string
    {
        //$ticketUrl = Crypt::encryptString($data);
        return QrCode::size(150)->color(129, 139, 105)->style('round')->generate($data);
    }
}