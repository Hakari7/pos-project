<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PaymentHistories;

class AdminOrderController extends Controller
{
    function orderList(){
        $order = Order::select('orders.*','users.name as user_name')
                ->leftJoin('users','orders.user_id','users.id')
                ->groupBy('order_code')
                ->get();
        return view('admin.order.orderList',compact('order'));
    }

    function orderDetails($order_code){
        $paymentHis = PaymentHistories::select('payment_histories.*')
                        ->where('payment_histories.order_code',$order_code)
                        ->first();

        $product = Order::select('orders.product_id','orders.count','orders.total_price','products.image','products.name as name','products.stock','products.price')
                    ->leftJoin('products','orders.product_id','products.id')
                    ->where('orders.order_code',$order_code)
                    ->get();

                    return view('admin.order.orderDetails',compact('paymentHis','product'));


    }
}
