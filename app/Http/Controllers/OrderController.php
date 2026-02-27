<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use App\Models\Order;


class OrderController extends Controller
{
    public function customerOrders()
    {
        $customer_id = auth()->guard('customer')->user()->id;
        $orders = Order::where('customer_id', $customer_id)->get();

        return view('customer/order', compact('orders'));
    }

    public function customerOrderStore(Request $request, $id)
    {
        $menu_id = $id;
        $merchant_id = request('merchant_id');
        $customer_id = auth()->guard('customer')->user()->id;
        $quantity = request('quantity');
        $delivery_date = Date::now();
        $data = [
            'merchant_id' => $merchant_id,
            'customer_id' => $customer_id,
            'menu_id' => $menu_id,
            'quantity' => $quantity,
            'delivery_date' => $delivery_date
        ];

        $order = Order::create($data);

        return redirect()->route('menuDetail', $order->menu_id)->with('success', 'Order berhasil dibuat!');
    }
}
