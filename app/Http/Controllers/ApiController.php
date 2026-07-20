<?php

namespace App\Http\Controllers;

use App\Models\Goods;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ApiController extends Controller
{
    /**
     * Простой JSON ответ
     */
    public function getUser(Request $request)
    {
        $data = [
            'id' => '46347567657',
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'request' => $request->all()
        ];
        
        // Самый простой способ
        return response()->json($data, 200);
    }

    public function getProduct()
    {
        /** @var array $result */
        $data = Goods::where('type', 'service')->get()->toArray();
        $result = array_map(function($item) {
            return [
                'id' => $item['metadata'],
                'group_id' => '8e88cc93-c83a-485c-ae4a-ff0b33e1eb9f',
                'name' => $item['title'],
                'paymentMethodType' => 1,
                'subject' => 4,
                'tax' => 6,
                'type' => 'simple',
                'unit' => 'Штука',
                'isWeight' => 0,
                'unitCode' => 0,
                'isOrderable' => false,
                'sku' => $item['article'],
                'price' => $item['price'],
                'nonTradable' => false,
                'noReturn' => 0
            ];
        }, $data);
        return response()->json($result);
    }
    
}