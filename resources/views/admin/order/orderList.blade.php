@extends('admin.layouts.master')

@section('content')
<div class="container">
    <div class=" d-flex justify-content-between my-2">
        <div class=""></div>
        <div class="">
            <form action="" method="get">

                <div class="input-group">
                    <input type="text" name="searchKey" value="" class=" form-control"
                        placeholder="Enter Search Key...">
                    <button type="submit" class=" btn bg-dark text-white"> <i
                            class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Date</th>
                        <th>Order Code</th>
                        <th>User Name</th>
                        <th>Action</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order as $item )
                <tr>

                        <td>{{$item->created_at->format('j-M-Y')}}</td>
                        <td><a href="{{route("order#orderDetails",$item->order_code)}}" class="orderCODE">{{$item->order_code}}</a></td>
                        <td>{{$item->user_name}}</td>
                        <td>
                           <select name="status" id="" class="form-select selectStatus">
                            <option value="0" {{ $item->status == 0 ? 'selected' : '' }}>Pending </option>
                            <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>Confirmed</option>
                            <option value="2" {{ $item->status == 2 ? 'selected' : '' }}>Rejected</option>
                           </select>
                        </td>
                    <td>
                                @if ($item->status == 0)
                                <i class="fa-regular fa-clock text-primary"></i>
                            @elseif ($item->status == 1)
                                <i class="fa-solid fa-check text-success"></i>
                            @else
                                <i class="fa-solid fa-xmark text-danger"></i>
                            @endif
                    </td>
                </tr>
                    @endforeach


                </tbody>
            </table>


        </div>
    </div>
</div>

@endsection

@section('content1')

<script>
$(document).ready(function(){
    $(".selectStatus").change(function(){
        var orderCODE = $(this).parents("tr").find(".orderCODE").text();

        var status = $(this).val();

        $.ajax({
            type : 'get',
            url : '/admin/order/orderStatus',
            data : {
                'orderCode' : orderCODE,
                'status' : status,
            },

            dataType : 'json',
            success : function(res){
             res.status == 'success'? location.reload() : "";
            }

        }
        )


    })
})

</script>


@endsection