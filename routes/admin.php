<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminOrderController;


Route::group(['prefix' =>'admin','middleware' =>'adminMiddleware'],function(){
    Route::get('dashboard',[AdminController::class,'dashboard'])->name('admin#dashboard');

    Route::prefix('category')->group(function () {
        Route::get('list',[CategoryController::class,'list'])->name('category#list');
        Route::post('create',[CategoryController::class,'create'])->name('category#create');
        Route::get('delete/{id}',[CategoryController::class,'delete'])->name('category#delete');
        Route::get('edit/{id}',[CategoryController::class,'edit'])->name('category#edit');
        Route::post('update/{id}',[CategoryController::class,'update'])->name('category#update');
    });

    Route::prefix('product')->group(function(){
        Route::get('createPage',[ProductController::class,'createPage'])->name('product#createPage');
        Route::post('create',[ProductController::class,'create'])->name('product#create');
        Route::get('list/{action?}',[ProductController::class,'list'])->name('product#list');
        Route::get('delete/{id}',[ProductController::class,'delete'])->name('product#delete');
        Route::get('edit/{id}',[ProductController::class,'edit'])->name('product#edit');
        Route::post('update/{id}',[ProductController::class,'update'])->name('product#update');
    });

    Route::prefix('profile')->group(function(){
        Route::get('change/password',[ProfileController::class,'changePasswordPage'])->name('profile#changePasswordPage');
        Route::post('change/password',[ProfileController::class,'changePassword'])->name('profile#changePassword');

        Route::get('edit',[ProfileController::class,'editProfile'])->name('profile#editProfile');
        Route::post('update',[ProfileController::class,'updateProfile'])->name('profile#updateProfile');
    });

    Route::prefix('order')->group(function(){
        Route::get('orderList',[AdminOrderController::class,'orderList'])->name('order#orderList');
        Route::get('orderDetails/{order_code}',[AdminOrderController::class,'orderDetails'])->name('order#orderDetails');
        Route::get('orderConfirm',[AdminOrderController::class,'orderConfirm'])->name('order#orderConfirm');
        Route::get('orderReject',[AdminOrderController::class,'orderReject'])->name('order#orderReject');
        Route::get('orderStatus',[AdminOrderController::class,'orderStatus'])->name('order#orderStatus');
    });

    Route::group(['middleware' => 'superadminMiddleware'],function(){

        Route::prefix('payment')->group(function(){

        });

        Route::group(['prefix'=>'account'],function(){
            Route::get('create/newAdmin',[AdminController::class,'createAdminPage'])->name('account#newAccountPage');
            Route::post('create/newAdmin',[AdminController::class,'createAdmin'])->name('account#newAccountPage');
            Route::get('admin/list',[AdminController::class,'adminList'])->name('account#adminList');
            Route::get('admin/deleteList/{id}',[AdminController::class,'adminDeleteList'])->name('account#adminDeleteList');

            Route::get('user/list',[AdminController::class,'userList'])->name('account#userList');
        });
    });


});