<?php

namespace App\Http\Controllers;






use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Socialite;

class SocialLoginController extends Controller
{
    //
    public function redirect($provider)
    {
        // return Socialite::driver('github')->redirect();
        // dd($provider);
        return Socialite::driver($provider)->redirect();
    }
    public function callBack($provider)
    {
        //  $user = Socialite::driver('github')->user();

        //     // $user->token
        // $socialLoginData = Socialite::driver($provider)->user();
        $socialLoginData = Socialite::driver($provider)->stateless()->user();
        // dd($socialLoginData);
        // $user = User::updateOrCreate([
        //     'github_id' => $socialLoginData->id,
        // ], [
        //     'name' => $socialLoginData->name,
        //     'email' => $socialLoginData->email,
        //     'nickname' => $socialLoginData->nickname,
        //     'profile' => $socialLoginData->profile,
        //     'provider' => $provider,
        //     'provider_token'=>$socialLoginData->token,
        //     'role'=>'user'

        // ]);
        $user = User::updateOrCreate([
            'provider_id' => $socialLoginData->id,
        ], [
            'name' => $socialLoginData->name,
            'email' => $socialLoginData->email,
            'nickname' => $socialLoginData->nickname,
            // 'profile' => $socialLoginData->profile,
            'provider' => $provider,
            'provider_id' => $socialLoginData->id,
            'provider_token' => $socialLoginData->token,
            'role' => 'user'

        ]);

        Auth::login($user);

        // return redirect('/dashboard');
        // return view('customer.home.list');
        return redirect()->route('customer#home');
    }
}
