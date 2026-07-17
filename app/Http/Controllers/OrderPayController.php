<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Services\PaymentService;


class OrderPayController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function handle(Request $request)
    {

        try {
            $mrh_pass1 = env('ROBOKASSA_PASSWORD1');
            $out_summ = $request->input('OutSum');
            $inv_id = $request->input('InvId');
            $shp_item = $request->input('Shp_item');
            $crc = $request->input('SignatureValue');
            $crc = strtoupper($crc);
            $secret = "$out_summ:$inv_id:$mrh_pass1:Shp_item=$shp_item";
            $my_crc = strtoupper(hash('sha256', $secret));
            $place = 'https://art-area.local/ticket/'.$shp_item;
            $is_valid = ($my_crc === $crc);

            if ($is_valid) {
                // Запускаем наш сервис обработки заказа
                $this->paymentService->completeOrder($shp_item);
            }

            return view('pay', [
                'out_summ' => $out_summ,
                'inv_id' => $inv_id,
                'place' => $place,
                'is_valid' => $is_valid
            ]);
        } catch (\Exception $e) {
            return view('pay', [
                'is_valid' => false,
                'message' => 'Ошибка обработки платежа: ' . $e->getMessage()
            ]);
        }
    }
}