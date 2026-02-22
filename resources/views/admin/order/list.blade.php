@extends('admin.layout.master')

@section('content')
    <div class="container">
        <div class=" d-flex justify-content-between my-2">
            <div class=""></div>
            <div class="">
                <form action="" method="get">

                    <div class="input-group">
                        <input type="text" name="searchKey" value="" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="row">
                    <div class="col-6">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong> <i class="fa-solid fa-triangle-exclamation"></i> Click Order Code!</strong> You can see
                            order Details
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
                <table class="table table-hover shadow-sm ">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Date</th>
                            <th>Order Code</th>
                            <th>Customer Name</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orderList as $order)
                            <tr>
                                <td>{{ $order->created_at->format('j-F-Y') }}</td>
                                <td>
                                    <a class="orderCode" href="{{ route('admin#order#listDetails', $order->order_code) }}">
                                        {{ $order->order_code }}
                                    </a>
                                </td>
                                <td>{{ $order->name }}</td>
                                {{-- <td>{{ $order->status}}</td> --}}
                                <td>
                                    <select name="" class="form-control status-change" id="">
                                        <option  @if ($order->status == 0) selected @endif
                                            value="0">Pending</option>
                                    @if ($order->count <= $order->stock)
                                            <option  @if ($order->status == 1) selected @endif
                                            value="1">Accept</option>
                                    @endif
                                        <option  @if ($order->status == 2) selected @endif
                                            value="2">Reject</option>
                                    </select>
                                </td>
                                <td>
                                    @if ($order->status == 0)
                                        <i class="fa-solid fa-spinner  text-warning me-3 "></i>
                                    @elseif ($order->status == 1)
                                        <i class="fa-solid fa-check  text-success me-3"></i>
                                    @else
                                        <i class="fa-solid fa-xmark text-danger me-3"></i>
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


@section('js-script')
    <script>
        $(document).ready(function() {
            $('.status-change').change(function() {
                // console.log("hi");
                status = $(this).val();


                orderCode = $(this).parents('tr').find('.orderCode').text();
                console.log(orderCode);
                console.log(status);

                data = {
                    'order_code': orderCode,
                    'status': status
                }

                   $.ajax({
                    type:'get',
                    url : '/admin/order/orderStatus',
                    data : data,
                    success: function(response){
                        console.log(response);
                        response.status == 'success' ?  location.reload():'';
                    }
                   })
            })

        })
    </script>
@endsection
