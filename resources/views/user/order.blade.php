@extends('user.layouts.master')

@section('content')

<div class="container " style="margin-top: 150px">
    <div>
        <table class="table table-hover shadow-sm ">
            <thead class="bg-primary text-white">
                <tr>
                    <th >Date</th>
                    <th>Order Code</th>
                    <th>Order Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($userOrder as $item )
                 <tr>
                    <td>{{$item->created_at->format('j-M-Y')}}</td>
                    <td >{{$item->order_code}}</td>

                        @if ($item->status==0)
                        <td> <i class="fa-regular fa-clock text-secondary"></i></td>
                        @endif

                        @if ($item->status==1)
                        <td> <i class="fa-solid fa-circle-check text-success"></i></td>
                        @endif

                        @if ($item->status==2)
                        <td> <i class="fa-solid fa-ban text-danger"></i></td>
                        @endif

                </tr>
                @endforeach


            </tbody>
        </table>
    </div>
</div>

@endsection