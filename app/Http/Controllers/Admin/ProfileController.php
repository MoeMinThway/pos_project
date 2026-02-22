<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    //
    public function changePasswordPage()
    {
        return view('admin.profile.changePassword');
    }

    public function editPage()
    {
        return view('admin.profile.editPage');
    }
    public function changePassword(Request $request)
    {
        $password =  Auth::user()->password;
        //    dd($password);
        if (Hash::check($request->oldPassword, $password)) {
            // dd('succees');
            $this->checkValidationPW($request);

            User::where('id', Auth::user()->id)->update([
                'password' => Hash::make($request->newPassword)
            ]);

            // return view('authentication.login');
            Alert::success('Success Title', 'Password change Success');

            return back();
            // Auth::logout();
            // $request->session()->invalidate();
            // $request->session()->regenerateToken();
            // return redirect("/");

        } else {
            Alert::error('Fail Title', 'Password change fail');

            return back();
        }
    }
    public function edit(Request $request)
    {
        // dd($request->toArray());

        //         "_token" => "VuuOFjnlMRW24SuZcpLezXvOSGQXgIyacpSCGkif"
        //   "name" => "Super Admin Account"
        //   "email" => "superAdmin@gmail.com"
        //   "phone" => "78000"
        //   "address" => "Yang"
        //   "image" =>
        $this->checkValidation($request);
        $data = $this->getData($request);
        if ($request->hasFile('image')) {
            if (Auth::user()->profile != null) {
                if (file_exists(public_path( '/profile/'.Auth::user()->profile ))) {
                    unlink(public_path()."/profile/".Auth::user()->profile);
                }
            }


            $filename = uniqid() . "_" . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . "/profile/", $filename);
            $data['profile'] = $filename;
        }else{
             $data['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::user()->id)->update($data);


        Alert::success('Success Title', 'Profile Updated Successfully');



        return back();
    }
    private function getData($request)
    {


        return [
            "name" => $request->name,
            "email" => $request->email,
            "phone" => $request->phone,
            "address" => $request->address

        ];
    }
    public function checkValidation($request)
    {
        $request->validate([
            "name" => 'required',
            "email" => 'required',
            "phone" => 'required',
            "address" => 'required',

        ]);
    }

    public function checkValidationPW($request)
    {

        $request->validate([
            'oldPassword' => "required",
            'newPassword' => "required|min:6|max:12|same:confirmPassword",
            'confirmPassword' => "required|min:6|max:12|same:newPassword",
        ]);
    }
}
