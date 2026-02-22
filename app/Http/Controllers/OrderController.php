<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentHistory;
use App\Models\Product;
use Illuminate\Http\Request;


class OrderController extends Controller
{
    //
    public function list()
    {
        $orderList = Order::select(
            'orders.id',
            'orders.order_code',
            'orders.count',
            'orders.created_at',
            'orders.status',
            'users.name',
            'products.stock'
        )
            ->leftJoin('users', 'users.id', 'orders.user_id')
            ->leftJoin('products', 'products.id', 'orders.product_id')
            ->groupBy('order_code')
            ->orderBy('orders.created_at', 'desc')
            ->get();
        // dd($orderList->toArray());
        $orderStatus = [];
        $status = true;

        // foreach($orderList as $item){
        //     array_push($orderStatus,$item->order_count > $item->stock ?  false: true);
        // }
        // // dd($orderStatus);
        return view('admin.order.list', compact('orderList'));
    }

    public function listDetails($orderCode)
    {
        // dd($orderCode);

        $order = Order::select(
            'orders.id as order_id',
            'orders.count as  order_count',
            'orders.order_code',
            'orders.created_at',
            'orders.user_id',
            'products.id as product_id',
            'products.image',
            'products.price',
            'products.stock',
            'products.name as product_name',
            'users.name as user_name',
            'users.phone as user_phone',
            'users.address as user_address'
        )
            ->leftJoin('products', 'products.id', 'orders.product_id')
            ->leftJoin('users', 'users.id', 'orders.user_id')
            ->where('orders.order_code', $orderCode)
            ->orderBy('orders.created_at', 'desc')
            ->get();
        // dd($order->toArray());

        $paymentHistory = PaymentHistory::select('payment_histories.*', 'payments.type as payment_type')
            ->leftJoin('payments', 'payments.id', 'payment_histories.payment_method')
            ->where("order_code", $order[0]->order_code)->first();


        $status = true;

        foreach ($order as $item) {

            if ($item->order_count <= $item->stock) {
                $status = true;
            }else{
                $status = false;
                break;

            }
        }

        return view('admin.order.orderDetails', compact(['order', 'paymentHistory','status']));
    }

    public function orderReject(Request $request)
    {
        logger($request->all());
        // dd("hi");

        Order::where('order_code', $request->orderCode)->update([
            'status' => 2
        ]);
        return response([
            'status' => "success",
            "message" => 'success'
        ], 200);
    }

    public function orderStatus(Request $request)
    {
        // logger($request->all());
        // dd($request->toArray());

        //           "order_code" => "CL-POS-86050391"
        //   "status" => "2"
        Order::where('order_code', $request->order_code)->update([
            'status' => $request->status
        ]);
        return response([
            'status' => "success",
            "message" => 'success'
        ], 200);
    }

    public function orderConfirm(Request $request){
        // logger($request->all());
        Order::where('order_code',$request[0]['order_code'])->update([
            'status' => 1   
        ]);
        foreach ($request->all() as $item) {
            Product::where('id',$item['product_id'])->decrement('stock',$item['count']);
            # code...
        }
             return response([
            'status' => "success",
            "message" => 'success'
        ], 200);
    }
}
