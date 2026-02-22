@extends('customer.layout.master')

@section('content')
    <div class="container " style="margin-top: 150px">
        <div class="row">
            <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Date</th>
                        <th>Order Code</th>
                        <th>Order Status</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- "id" => 4
    "product_id" => 1
    "user_id" => 4
    "count" => 10
    "status" => "0"
    "order_code" => "CL-POS-96926357"
    "created_at" => "2026-02-21T06:24:33.000000Z"
    "updated_at" => "2026-02-21T06:24:33.000000Z" --}}
                    @foreach ($orderList as $order)
                        <tr>
                            <td>{{ $order->created_at->format('j-F-Y') }}</td>
                            <td>{{ $order->order_code }}</td>
                            <td>
                                @if ($order->status == 0)
                                    <i class="fa-solid fa-spinner btn btn-sm btn-warning rounded shadow-sm px-2 my-2 me-3 "></i> <span class="text-warning">Pending</span>
                                @elseif ($order->status == 1)
                                    <i class="fa-solid fa-check btn btn-sm btn-success rounded shadow-sm px-2 my-2 me-3"></i><span class="text-success">Success</span>
                                @else
                                    <i class="fa-solid fa-xmark btn btn-sm btn-danger rounded shadow-sm px-2 my-2 me-3"></i><span class="text-danger">Reject</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </div>
@endsection
