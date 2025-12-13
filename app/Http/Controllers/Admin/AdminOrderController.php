<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PaymentHistories;
use App\Http\Controllers\Controller;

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

        $product = Order::select('orders.product_id','orders.status','orders.count','orders.total_price','products.image','products.name as name','products.stock','products.price')
                    ->leftJoin('products','orders.product_id','products.id')
                    ->where('orders.order_code',$order_code)
                    ->get();

                    return view('admin.order.orderDetails',compact('paymentHis','product'));
    }

    public function orderConfirm(Request $request){

        $orders = Order::where('order_code',$request->orderCode)->get();

        foreach ($orders as $item) {
            Product::where('id',$item->product_id)->decrement('stock',$item->count);
        }


        Order::where('order_code',$request->orderCode)->update([
            'status' => 1
        ]);

        return response()->json([
            "status" => "success",
            "message" => "confirm successfully"
        ],200);
    }

    public function orderReject(Request $request){
        Order::where('order_code',$request->orderCode)->update([
            'status' => 2
        ]);

        return response()->json([
            "status" => "success",
            "message" => "reject successfully"
        ],200);
    }

    public function orderStatus(Request $request){
        $order = Order::where('order_code',$request->orderCode)->update([
            'status' => $request->status
        ]);

        return response()->json([
            "status" => "success",
            "message" => "orderStatus is successfully changed"
        ],200);


    }
}
