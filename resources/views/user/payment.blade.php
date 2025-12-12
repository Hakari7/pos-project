@extends('user.layouts.master');

@section('content')

<div class="container " style="margin-top: 150px">
    <div class="row">
        <div class="card col-12 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-5">
                        <h5 class="mb-4">Payment methods</h5>
                        @foreach ($paymentAcc as $item )
                          <div class="">
                            <b>{{$item->type}}</b> ( Name : {{$item->account_name}})
                        </div>

                        Account : {{$item->account_number}}

                        <hr>
                        @endforeach



                    </div>
                    <div class="col">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                Payment Info
                            </div>
                            <div class="card-body">
                                <div class="">
                                    <form action="{{route('user#order')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row mt-4">
                                            <div class="col">
                                                <input type="text" name="name" id="" readonly value="{{Auth::user()->name}}"
                                                    class="form-control " placeholder="User Name...">
                                            </div>
                                            <div class="col">
                                                <input type="text" name="phone" id="" value="" class="form-control "
                                                    placeholder="09xxxxxxxx">
                                            </div>
                                            <div class="col">
                                                <input type="text" name="address" id="" value=""
                                                    class="form-control " placeholder="Address...">
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col">

                                                <select name="paymentType" id="" class=" form-select ">
                                                    <option value="">Choose Payment methods...</option>
                                                    @foreach ($paymentAcc as $items )
                                                   <option value="{{$items->id}}">{{$items->type}}</option>
                                                @endforeach
                                                </select>
                                            </div>
                                            <div class="col">
                                                <input type="file" name="payslipImage" id="" class="form-control ">

                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col">
                                                <input type="hidden" name="orderCode" value="{{$temp[0]['order_code']}}">
                                                Order Code : <span class="text-secondary fw-bold">{{$temp[0]['order_code']}}</span>
                                            </div>
                                            <div class="col">
                                                <input type="hidden" name="totalAmount" value="{{$temp[0]['finalTotal']}}">
                                                Total amt : <span class=" fw-bold"> {{$temp[0]['finalTotal']}} mmk</span>
                                            </div>
                                        </div>

                                        <div class="row mt-4 mx-2">
                                            <button type="submit" class="btn btn-outline-success w-100"><i
                                                    class="fa-solid fa-cart-shopping me-3"></i> Order
                                                Now...</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection