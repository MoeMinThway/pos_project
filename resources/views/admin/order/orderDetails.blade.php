@extends('admin.layout.master')

@section('content')
    <div class="container-fluid">


        <a href="{{ route('admin#order#list') }}" class=" text-black m-3"> <i class="fa-solid fa-arrow-left-long"></i> Back</a>

        <!-- DataTales Example -->


        <div class="row">
            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-header bg-primary text-white mt-3">
                    User Information
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Name :</div>
                        <div class="col-7">{{ $order[0]->user_name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Phone :</div>
                        <div class="col-7">
                            {{ $order[0]->user_phone ==null ? '...':$order[0]->user_phone}}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Addr :</div>
                        <div class="col-7">
                            {{ $order[0]->user_address == null ? '...' : $order[0]->user_address }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Order Code :</div>
                        <div class="col-7" id="orderCode"> {{ $order[0]->order_code }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Order Date :</div>
                        <div class="col-7">{{ $order[0]->created_at->format('j-F-Y') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Total Price :</div>
                        <div class="col-7">
                           {{ $paymentHistory->total_amt }} mmk<br>
                            <small class=" text-danger ms-1">( Contain Delivery Charges )</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-header bg-primary text-white mt-3">
                    Payment History Information
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Address :</div>
                        <div class="col-7">   {{ $paymentHistory->address }}</div>
                    </div>
                        <div class="row mb-3">
                        <div class="col-5">Contact Phone :</div>
                        <div class="col-7">   {{ $paymentHistory->phone }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Payment Method :</div>
                        <div class="col-7">   {{ $paymentHistory->payment_type }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Purchase Date :</div>
                        <div class="col-7">   {{ $paymentHistory->created_at->format('j-F-Y') }}</div>
                    </div>
                    <div class="row mb-3">
                        <img style="width: 150px" src="{{{ asset('payslipImage/'.$paymentHistory->payslipImage) }}}" class=" img-thumbnail">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between">
                    <div class="">
                        <h6 class="m-0 font-weight-bold text-primary">Order Board</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover shadow-sm text-center dataTable" id="productTable">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="col-2">Image</th>
                                <th>Name</th>
                                <th>Available Stock</th>
                                <th>Order Count </th>

                                <th>Product Price (each)</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- "order_id" => 18
    "order_count" => 5
    "order_code" => "CL-POS-46426937"
    "created_at" => "2026-02-21T08:58:17.000000Z"
    "product_id" => 1
    "image" => "69948ee7a32fa_acer_aspire_5.jpg"
    "price" => 1200
    "stock" => 20 --}}
                            @foreach ($order as $item)
                                <tr>
                                    <input type="hidden" class="productId" value="{{ $item->product_id }}">
                                    <input type="hidden" class="productOrderCount" value="{{ $item->order_count }}">

                                    <td>
                                        <img src="{{ asset('productImage/' . $item->image) }}" class=" w-25 img-thumbnail">
                                    </td>
                                    <td>{{ $item->product_name }}}</td>
                                    <td>{{ $item->stock }}</td>
                                    <td>{{ $item->order_count }} @if ($item->order_count > $item->stock)
                                            <small class="text-danger"> ( out of stock ) </small>
                                        @endif
                                    </td>

                                    <td>{{ $item->price }}mmk</td>
                                    <td>{{ $item->price * $item->order_count }} mmk</td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <div class="">
                    @if ($status != false)
<input type="button" id="btn-order-confirm" class="btn btn-success rounded shadow-sm" value="Confirm">
                    @endif

                    <input type="button" id="btn-order-reject" class="btn btn-danger rounded shadow-sm" value="Reject">
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js-script')

    <script>
        $(document).ready(function(){
            $('#btn-order-reject').click(function(){
                console.log("hi");

               orderCode =  $('#orderCode').text();
               $.ajax({
                type:'get',
                url : '/admin/order/orderReject',
                data : {"orderCode":orderCode},
                success: function(response){
                    // console.log(response);
                    response.status == 'success' ?  location.href="/admin/order/list/" : location.reload();
                }
               })
            })
            $('#btn-order-confirm').click(function(){

               orderCode =  $('#orderCode').text();
                orderList =[];

                $(".dataTable tbody tr").each(function(index,row){
                    productId = $(row).find('.productId').val();
                    count = $(row).find('.productOrderCount').val();
                    orderList.push({
                        "product_id":productId,
                        'count':count,
                        'order_code':orderCode
                });

                })
                // console.log(orderList);



               $.ajax({
                type:'get',
                url : '/admin/order/orderConfirm',
                data : Object.assign({},orderList),
                success: function(response){
                    // console.log(response);
                    response.status == 'success' ?  location.href="/admin/order/list/" : location.reload();
                }
               })
            })

        })
    </script>
@endsection
