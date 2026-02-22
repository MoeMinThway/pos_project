<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    //

    public function dashboard()
    {

        $totalSaleAmount = PaymentHistory::sum('total_amt');
        $orderCount = Order::whereIn('status',[0,1])->count('id');
           $registerUser = User::where('role','user')->count('id');
                   $pendingCount = Order::whereIn('status',[0])->count('id');

        return view('admin.home.dashboard',compact('totalSaleAmount','orderCount','registerUser','pendingCount'));
    }

    public function createPage()
    {
        return view('admin.account.create');
    }
    public function create(Request $request)
    {
        // dd($request->toArray());
        //           "name" => "asas"
        //   "email" => "asasa@gmail.com"
        //   "password" => "sasa"
        //   "confirmPassword" => "asa"
        $this->checkValidation($request);

        $data = $this->getData($request);

        User::create($data);

        Alert::success('Success Title', 'Product Created Successfully');

        // dd($data);
        return back();
    }


    public function adminList($action = 'default')
    {
            // $admins =     User::orWhere('role', 'superAdmin')
            // ->orWhere('role', 'admin')

        $admins =     User::whereIn('role',['admin','superAdmin'])

            ->when(request('searchKey'), function ($query) {
            $query->whereAny([
                'id',
                'name',
                'email',
                'address',
                'phone',
                'nickname',
                'role'
            ], 'like', '%' . request('searchKey') . '%');
        })
            ->paginate(4);
        // dd($admins->toArray());
        return view('admin.account.adminList', compact(['admins']));
    }

    public function userList($action = 'default')
    {

        $users =     User::when(request('searchKey'), function ($query) {
            $query->whereAny([
                'id',
                'name',
                'email',
                'address',
                'phone',
                'nickname','role'
            ], 'like', '%' . request('searchKey') . '%');
        })
            ->where('role', 'user')->paginate(4);
        // dd($users->toArray());
        return view('admin.account.userList', compact(['users']));
    }


    public function paymentList($action = 'default ')
    {
        $payments = Payment::when(request('searchKey'), function ($query) {
            $query->orWhereAny([
                'account_name',
                'account_number',
                'type'
            ], 'like', '%' . request('searchKey') . '%');
        })
            ->paginate(5);

        return view('admin.payement.list', compact(['payments']));
    }

    public function createPayment(Request $request)
    {
        //         dd($request->toArray());
        // "accountName" => "aas"
        //   "accountNumber" => "asa"
        //   "type" => "ssas"
        $this->checkValidationPayment($request);
        $data = $this->getPayment($request);

        // dd($data);

        Payment::create($data);

        Alert::success('Success Title', 'Payment Created Successfully');

        return back();
    }
    public function deletePayement($id)
    {
        // dd($id);
        Payment::where('id', $id)->delete();


        Alert::success(title: 'Success Title', text: 'Payment Deleted Successfully');

        return back();
    }


    public function editPayementPage($id)
    {

        $payments = Payment::when(request('searchKey'), function ($query) {
            $query->orWhereAny([
                'account_name',
                'account_number',
                'type'
            ], 'like', '%' . request('searchKey') . '%');
        })
            ->paginate(5);

        $payment = Payment::where('id', $id)->first();
        return view('admin.payement.editPage', compact(['payments', 'payment']));
    }

    public function editPayment(Request $request)
    {
        $this->checkValidationPayment($request);
        $data = $this->getPayment($request);
        Payment::where('id', $request->id)->update($data);

        Alert::success('Success Title', text: 'Payment Updated Successfully');

        return back();
    }

    private function getPayment($request)
    {
        return [
            "account_name" =>  $request->accountName,
            "account_number" =>  $request->accountNumber,
            "type" =>  $request->type,
        ];
    }
    private function checkValidationPayment($request)
    {
        $request->validate([
            "accountName" =>  'required',
            "accountNumber" =>  'required',
            "type" =>  'required',

        ]);
    }

    public function adminDelete($id)
    {

        User::where('id', $id)->delete();
        Alert::success(title: 'Success Title', text: 'Admin Deleted Successfully');

        return back();
    }

    private function getData($request)
    {
        return [
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            'role' => 'admin',
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),

        ];
    }
    private function checkValidation($request)
    {
        $request->validate([
            "name" => 'required',
            "email" => 'required|unique:users,email',
            "password" => 'required|same:confirmPassword',
            "confirmPassword" => 'required|same:password',
        ]);
    }
}
