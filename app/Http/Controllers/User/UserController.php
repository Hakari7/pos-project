<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Rating;
use App\Models\Comment;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\PaymentHistories;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function userHome(){
        $products = Product::select('products.id','products.name','products.price','products.description','products.stock','products.image','products.created_at','products.category_id','categories.name as category_name')
                    ->leftJoin('categories','products.category_id','categories.id')
                    ->when(request('categoryId'),function($query){
                        $query->where('products.category_id',request('categoryId'));
                    })
                    ->when(request('searchKey'),function($query){
                        $query->where('products.name','like','%'.request('searchKey').'%');
                    })
                    ->when(request('minPrice') != null && request('maxPrice') !=null, function($query){
                        $query->whereBetween('products.price',[request('minPrice'),request('maxPrice')]);
                    })
                    ->when(request('minPrice') == null && request('maxPrice') !=null, function($query){
                        $query->where('products.price','<=',request('maxPrice'));
                    })
                    ->when(request('minPrice') != null && request('maxPrice') ==null, function($query){
                        $query->where('products.price','>=',request('minPrice'));
                    })
                    ->when(request('sortingType'),function($query){
                        $sortingRules = explode(',',request('sortingType'));  // string ko array pyaung tr
                        $query->orderBy('products.'.$sortingRules[0],$sortingRules[1]);
                    })
                    ->orderBy('products.created_at','desc')
                    ->get();

        $categories = Category::get();
        return view('user.home.list',compact('products','categories'));
    }

    public function productDetails($id){

        $product= Product::select('products.*','categories.name as category_name')->leftJoin('categories','products.category_id','categories.id')
                    ->where('products.id',$id)
                    ->first();

        $comments = Comment::select('comments.*','users.id as user_id','users.name as user_name')
                    ->leftJoin('users','users.id','comments.user_id')
                    ->where('comments.product_id',$id)
                    ->orderBy('comments.created_at','desc')
                    ->get();

        $rating = number_format(Rating::where('product_id',$id)->avg('count'));

        $userRating = Rating::where('user_id',Auth::user()->id)->where('product_id', $id)->value('count');
        return view('user.details',compact('product','comments','rating','userRating'));
    }

    public function comments(Request $request){
        Comment::create(
            [
                'product_id' => $request->productId,
                'user_id' => Auth::user()->id,
                'message' => $request->comment
            ]
            );
            return back();
    }

    public function deleteComment($id){
        Comment::where('id',$id)->delete();
        return back();
    }

    public function rating(Request $request){
        Rating::updateOrCreate([
            'product_id' => $request->productId,
                'user_id' => Auth::user()->id
        ],
            [
                'product_id' => $request->productId,
                'user_id' => Auth::user()->id,
                'count' => $request->productRating
            ]
        );
        return back();
    }

    public function cart(){

        $cart = Cart::select('carts.*','products.id as product_id','products.image','products.name as product_name','products.price')
                ->leftJoin('products','carts.product_id','products.id')
                ->where('carts.user_id',Auth::user()->id)
                ->get();

                $priceTotal = 0;
                foreach($cart as $item){
                    $priceTotal += $item->price * $item->qty;
                }

        return view('user.cart',compact('cart','priceTotal'));
    }

    public function addCart(Request $request){
        Cart::create([
            'user_id' => $request->userId,
            'product_id' => $request->productId,
            'qty' => $request->qty
        ]);

        return back();
    }

    public function cartDelete(Request $request){
            $cartId = $request['cartId'];

            Cart::where('id',$cartId)->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'cart is deleted'
            ],200);
    }

    public function transferData(Request $request){
        $orderTemp = [];

        foreach ($request->all() as $item ){
            array_push($orderTemp,[
                'product_id' => $item['product_id'],
                'user_id' => $item['user_id'],
                'count' => $item['count'],
                'status' => $item['status'],
                'order_code' => $item['order_code'],
                'total_price' =>$item['total_price'],
                'finalTotal' => $item['finalTotal']


            ]);
        }

        Session::put('tempcart',$orderTemp);

        return response()->json([
            'status' => 'success',
            'message' => 'temp storage created!'],200);


    }

    public function paymentPage(){
        $paymentAcc = Payment::select('payments.*')->orderBy('type','asc')-> get();
        $temp = Session::get('tempcart');
        return view('user.payment',compact('paymentAcc','temp'));
    }

    public function order(Request $request){
        $tempData = Session::get('tempcart');
        foreach ($tempData as $item) {
            Order::create([
            'product_id' => $item['product_id'],
            'user_id' => $item['user_id'],
            'count' => $item['count'],
            'status' => $item['status'],
            'order_code' => $item['order_code'],
            'total_price' => $item['total_price']
            ]);
        }


        if($request->hasFile('payslipImage')){
            $file = uniqid().$request->file('payslipImage')->getClientOriginalName();
            $request->file('payslipImage')->move(public_path().'/paySlips/',$file);
            $paymentslip = $file;
        }

        $paymentHis = PaymentHistories::create([
            'user_name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method'=> $request->paymentType,
            'order_code' => $request->orderCode,
            'total_amt' => $request->totalAmount,
            'payslip_Image' => $paymentslip
        ]);

        return to_route('user#orderStatus');
    }

    public function orderStatus(){
        $userOrder = Order::select('orders.created_at','orders.order_code','orders.status')
        ->where('user_id',Auth::user()->id)
        ->groupBy('order_code')
        ->get();
        return view('user.order',compact('userOrder'));
    }

}
