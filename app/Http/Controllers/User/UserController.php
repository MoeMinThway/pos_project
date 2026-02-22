<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentHistory;
use App\Models\Product;
use App\Models\Rating;
// use Symfony\Component\HttpFoundation\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    //
    public function customerHome()
    {
        // if(request('sortingType')){
        //     $sortingRule =explode(",",request('sortingType'));
        // }

        $products = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'products.image', 'categories.id as category_id', 'categories.name as category_name')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->when(request('categoryId'), function ($query) {
                $query->where('products.category_id', '=', request("categoryId"));
            })
            ->when(request('searchKey'), function ($query) {
                $query->where(
                    'products.name',
                    'like',
                    '%' . request("searchKey") . "%"
                );
            })

            //min = true || max = true
            ->when(request('minPrice') != null && request('maxPrice') != null, function ($query) {
                $query->whereBetween('products.price', [request('minPrice'), request('maxPrice')]);
            })
            //min = true || max = false
            ->when(request('minPrice') != null && request('maxPrice') == null, function ($query) {
                $query->where('products.price', ">=", request('minPrice'));
            })
            //min = false || max = true
            ->when(request('minPrice') == null && request('maxPrice') != null, function ($query) {
                $query->where('products.price', "<=", request('maxPrice'));
            })

            ->when(request('sortingType'), function ($query) {
                $sortingRule = explode(",", request('sortingType'));
                $query->orderBy('products.' . $sortingRule[0], $sortingRule[1]);
            })


            // ->orderBy('products.created_at', 'desc')
            ->get();
        // dd($products->toArray());
        $categories = Category::get();
        return view('customer.home.list', compact(['products', 'categories']));
    }

    public function productsDetails($id)
    {

        // dd($id);
        $forId = $id;
        $product = Product::select('products.id', 'products.name', 'products.price', 'products.stock', 'products.description', 'products.image', 'categories.id as categort_id', 'categories.name as category_name')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->where('products.id', $id)->first();

        $comments = Comment::select("comments.id as comment_id", 'users.id as user_id', 'users.profile', 'users.name', 'comments.message', 'comments.created_at')
            ->leftJoin('users', 'users.id', 'comments.user_id')
            ->where('comments.product_id', $id)
            ->orderBy('comments.created_at', 'desc')
            ->get();

        // $ratings = Rating::where('product_id', $id)->get();
        // $total = 0;
        // foreach ($ratings as $rating) {
        //     $total += $rating->count;
        // }
        // $avgRating= $total / count($ratings);
        // dd($avgRating);
        $rating = Rating::where('product_id', $id)->avg('count');
        $stars = number_format($rating);
        // dd($rating);

        $userSelectedRating =  Rating::where('user_id', Auth::user()->id)->where('product_id', $id)->avg('count');
        $userSelectedRating = number_format($userSelectedRating);
        // dd($userSelectedRating);
        return view("customer.product.details", compact(['product', 'comments', 'stars', 'userSelectedRating']));
    }

    public function createComment(Request $request)
    {
        // dd($request->toArray());
        //         "_token" => "bg6HnEne9jKUvlwH3MC8cXUZGcc99SzPK7Tv2WFL"
        //   "productId" => "3"
        //   "comment" => "dadad"
        $this->valdiatCmt($request);
        $data = $this->getComment($request);

        Comment::create($data);

        Alert::success('Success Title', 'Comment Created Successfully');



        return back();
    }
    public function deleteComment($id)
    {
        // dd($id);
        Comment::where('id', $id)->delete();
        // Alert::success('Success Title', 'Delete Created Successfully');

        return back();
    }

    public function rating(Request $request)
    {
        // dd($request->toArray());
        //           "productId" => "2"
        //   "productRating" => "5"

        // $data = $this->getRating($request);

        // Rating::create($data);
        Rating::updateOrCreate(

            [
                "user_id" => Auth::user()->id,
                "product_id" => $request->productId,
            ],
            [
                "product_id" => $request->productId,
                "count" => $request->productRating,
                "user_id" => Auth::user()->id,
            ]

        );
        Alert::success('Success Title', 'Rating Created Successfully');

        return back();
    }

    public function cartPage()
    {
        $carts = Cart::select('carts.id as cart_id', 'carts.qty', 'products.id as product_id', 'products.name', 'products.price', 'products.image')
            ->leftJoin('products', 'carts.product_id', 'products.id')
            ->where('carts.user_id', Auth::user()->id)
            ->get();
        // dd($carts->toArray());
        $total = 0;

        foreach ($carts as $cart) {
            $total += $cart->price * $cart->qty;
        }
        return view('customer.cart', compact(['carts', 'total']));
    }
    public function creatCart(Request $request)
    {
        // dd($request->toArray());
        //           "userId" => "2"
        //   "productId" => "1"
        //   "qty" => "2"

        // dd($request->toArray());
        //           "title" => "Moe MIn"
        //   "message" => "Xasasa"
        // dd($request->toArray());
        $request->validate([
            "productId" => "required",
            "qty" => "required",
            'userId' => 'required'
        ]);
        Cart::create([
            "product_id" => $request->productId,
            "qty" => $request->qty,
            'user_id' => $request->userId,
        ]);

        Alert::success('Success Title', 'Cart Added Successfully');

        return back();
    }

    public function contact()
    {
        return view('customer.contact');
    }

    public function contactCreate(Request $request)
    {
        // dd($request->toArray());
        //           "title" => "Moe MIn"
        //   "message" => "Xasasa"
        $request->validate([
            "title" => "required",
            "message" => "required",
        ]);
        Contact::create([
            "title" => $request->title,
            "message" => $request->message,
            'user_id' => Auth::user()->id
        ]);

        Alert::success('Success Title', 'Contact Created Successfully');

        return back();
    }
    public function deleteCart(Request $request)
    {
        // logger($request->all());
        $cartId = $request['cartId'];

        Cart::where("id", $cartId)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'cart delete success'
        ], 200);
    }

    public function tempStorage(Request $request)
    {
        // logger($request->all());

        $orderTemp = [];
        foreach ($request->all() as $item) {
            array_push($orderTemp, [
                'product_id' => $item['product_id'],
                'user_id' => $item['user_id'],
                'count' =>  $item['count'],
                'status' =>  $item['status'],
                'order_code' =>  $item['order_code'],
                'finalTotal' =>  $item['finalTotal'],
            ]);
        }
        // logger($orderTemp);
        Session::put('tempCart', $orderTemp);

        return response()->json([
            'status' => 'success',
            'message' => 'Temp storage success'
        ], 200);
    }

    public function  paymentPage()
    {
        //   logger(Session::get('tempCart'));
        $orderList =  Session::get('tempCart');
        // dd($orderList);
        $payments =  Payment::orderBy('type', 'desc')
            ->get();
        //    dd($payments->toArray());
        return view('customer.payment', compact(['payments', 'orderList']));
    }
    public function order(Request $request)
    {
        // dd($request->toArray());
        //         "name" => "Moe Min Thway"
        //   "phone" => "(09) 75149-1919xg"
        //   "address" => "asas"
        //   "paymentType" => "1"
        //   "orderCode" => null
        //   "totalAmount" => null
        //   "payslipImage" =>
        $request->validate([
            "name" => 'required',
            "phone" => 'required',
            "address" => 'required',
            "paymentType" => 'required',
            "payslipImage"=>'required'

        ]);
        $orderTemp = Session::get('tempCart');

        $paymentHistoryData = [
            'user_name' => $request->name,
            "phone" => $request->phone,
            "address" => $request->address,
            'payment_method' => $request->paymentType,
            'order_code' => $request->orderCode,
            'total_amt' => $request->totalAmount,
        ];

        if ($request->hasFile('payslipImage')) {
            $filename = uniqid() . "_" . $request->file('payslipImage')->getClientOriginalName();
            $request->file('payslipImage')->move(public_path() . "/payslipImage/", $filename);
            $paymentHistoryData['payslipImage'] = $filename;
        }

        PaymentHistory::create($paymentHistoryData);
        // Order::create($orderTemp);

        foreach ($orderTemp as $item) {
            Order::create([
                'product_id' => $item['product_id'],
                'user_id' => $item['user_id'],
                'count' =>  $item['count'],
                'status' =>  $item['status'],
                'order_code' =>  $item['order_code'],

            ]);
          Cart::where('user_id', $item['user_id'])->where('product_id',$item['product_id'])->delete();
        }


        Alert::success('Success Title', 'Order Created Successfully');

        // return to_route('customer#home');
        return  to_route('customer#orderListPage');
    }

    public function orderListPage(){
        $orderList = Order::
        groupBy('order_code')->
        where('user_id',Auth::user()->id)->orderBy(
            'created_at','desc'
        ) ->get();
        // dd($orderList->toArray());
        return view('customer.orderList',compact(['orderList']));
    }

    // private function getRating($request)
    // {
    //     return    [

    //     ];
    // }

    private function getComment($request)
    {
        return [
            "product_id" => $request->productId,
            "message" => $request->comment,
            "user_id" => Auth::user()->id,
        ];
    }
    private function valdiatCmt($request)
    {
        $request->validate([
            "comment" => "required"
        ]);
    }
}
