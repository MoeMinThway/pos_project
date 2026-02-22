<?php


use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => "customer", 'middleware' => 'userMiddleWare'], function () {

    Route::get("home", [UserController::class, 'customerHome'])->name("customer#home");
    Route::get("details/{id}", [UserController::class, 'productsDetails'])->name("customer#product#details");
    Route::post("create/comment", [UserController::class, 'createComment'])->name("customer#product#createComment");
    Route::get("delete/comment/{id}", [UserController::class, 'deleteComment'])->name("customer#product#deleteComment");
    Route::post("rating", [UserController::class, 'rating'])->name("customer#product#rating");

    Route::get("contact", [UserController::class, 'contact'])->name("customer#contact");
    Route::post("contact", [UserController::class, 'contactCreate'])->name("customer#contactCreate");

    Route::get("cartPage", [UserController::class, 'cartPage'])->name("customer#cartPage");
    Route::post("creatCart", [UserController::class, 'creatCart'])->name("customer#creatCart");
    Route::get("deleteCart", [UserController::class, 'deleteCart'])->name("customer#deleteCart");
    Route::get("paymentPage", [UserController::class, 'paymentPage'])->name("customer#paymentPage");
    Route::get("tempStorage", [UserController::class, 'tempStorage'])->name("customer#tempStorage");
    Route::post("order",  [UserController::class, 'order'])->name("customer#order");
        Route::get("orderListPage",  [UserController::class, 'orderListPage'])->name("customer#orderListPage");

});
