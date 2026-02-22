<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialLoginController;
use Illuminate\Support\Facades\Route;

require_once __DIR__.'/admin.php';
require_once __DIR__.'/customer.php';

Route::get('/', function () {
    // return view('authentication.login');
      return redirect('login');
    // return view('customer.home.list');
});

// Route::get('/dashboard', function () {
//     // return view('customer.home.list');

// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//social login

use Laravel\Socialite\Socialite;

// Route::get('/auth/redirect', function () {
//     return Socialite::driver('github')->redirect();
// });

// Route::get('/auth/callback', function () {
//     $user = Socialite::driver('github')->user();

//     // $user->token
// });

///auth/google/redirect
//auth/github/redirect
Route::get('/auth/{provider}/redirect',[SocialLoginController::class,"redirect"])->name("social#redirect");

Route::get('/auth/{provider}/callback', [SocialLoginController::class,"callBack"])->name("social#callback");




// ==

require __DIR__.'/auth.php';
