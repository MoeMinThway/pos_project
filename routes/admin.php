<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;



Route::group(['prefix' => "admin", 'middleware' => 'adminMiddleWare'], function () {

    Route::get("home", [AdminController::class, 'dashboard'])->name("admin#dashboard");


    Route::group(['prefix' => 'category'], function () {
        Route::get("list", [CategoryController::class, 'list'])->name("admin#category#list");
        Route::post("create", [CategoryController::class, 'create'])->name("admin#category#create");
        Route::get("delete/{id}", [CategoryController::class, 'delete'])->name("admin#category#delete");
        Route::get("editPage/{id}", [CategoryController::class, 'editPage'])->name("admin#category#editPage");
        Route::post("edit/{id}", [CategoryController::class, 'edit'])->name("admin#category#edit");
    });

    Route::group(['prefix' => 'product'], function () {
        Route::get("createPage", [ProductController::class, 'createPage'])->name("admin#product#createPage");
        Route::post("create", [ProductController::class, 'create'])->name("admin#product#create");
        Route::get("list/{action?}", [ProductController::class, 'list'])->name("admin#product#list");
        Route::get("delete/{id}", [ProductController::class, 'delete'])->name("admin#product#delete");
        Route::get("editPage/{id}", [ProductController::class, 'editPage'])->name("admin#product#editPage");
        Route::post("edit", [ProductController::class, 'edit'])->name("admin#product#edit");
        Route::get('details/{id}', [ProductController::class, 'details'])->name('admin#product#details');
        // Route::get(uri: "edit", [ProductController::class, 'edit'])->name("admin#product#edit");
    });

    Route::group(['prefix' => 'profile'], routes: function () {
        Route::get("change/password", [ProfileController::class, 'changePasswordPage'])->name("admin#profile#changePasswordPage");
        Route::post("change/password", [ProfileController::class, 'changePassword'])->name("admin#profile#changePassword");
        Route::get("editPage", [ProfileController::class, 'editPage'])->name("admin#profile#editPage");
        Route::post("edit", [ProfileController::class, 'edit'])->name("admin#profile#edit");
    });
    Route::group(['prefix' => 'order'], routes: function () {
        Route::get("list", [OrderController::class, 'list'])->name("admin#order#list");
        Route::get("listDetails/{orderCode}", [OrderController::class, 'listDetails'])->name("admin#order#listDetails");
        Route::get("orderReject", [OrderController::class, 'orderReject'])->name("admin#order#orderReject");
        Route::get("orderStatus", [OrderController::class, 'orderStatus'])->name("admin#order#orderStatus");
        Route::get("orderConfirm", [OrderController::class, 'orderConfirm'])->name("admin#order#orderConfirm");
    });

    Route::group(['middleware' => 'superAdminMiddleWare'], routes: function () {


        Route::group(attributes: ['prefix' => 'payment'], routes: function () {
            Route::get('paymentList{action?}', [AdminController::class, 'paymentList'])->name("admin#payment#paymentList");
            Route::post('createPayment', [AdminController::class, 'createPayment'])->name("admin#payment#createPayment");
            Route::get('deletePayement/{id}', [AdminController::class, 'deletePayement'])->name("admin#payment#deletePayement");
            Route::get('editPayementPage/{id}', [AdminController::class, 'editPayementPage'])->name("admin#payment#editPayementPage");
            Route::post('editPayement', [AdminController::class, 'editPayment'])->name("admin#payment#editPayment");
        });
        Route::group(['prefix' => 'account'], routes: function () {
            Route::get('create/new/admin', [AdminController::class, 'createPage'])->name("admin#account#createPage");
            Route::post('create/new/admin', [AdminController::class, 'create'])->name("admin#account#create");
            Route::get('admin/list/{action?}', [AdminController::class, 'adminList'])->name("admin#account#adminList");
            Route::get('admin/delete/{id}', [AdminController::class, 'adminDelete'])->name("admin#account#adminDelete");
            Route::get('user/list', [AdminController::class, 'userList'])->name("admin#account#userList");
        });
    });
});
