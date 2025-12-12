<?php

use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' =>'user','middleware' => 'userMiddleware'],function(){
    Route::get('home',[UserController::class,'userHome'])->name('userHome');
    Route::get('product/details/{id}',[UserController::class,'productDetails'])->name('user#productDetails');

    Route::post('product/comments',[UserController::class,'comments'])->name('user#comments');
    Route::get('product/deleteComments/{id}',[UserController::class,'deleteComment'])->name('user#deleteComment');

    Route::post('product/rating',[UserController::class,'rating'])->name('user#rating');

    Route::post('product/addCart',[UserController::class,'addCart'])->name('user#addCart');
    Route::get('product/cart',[UserController::class,'cart'])->name('user#cart');
    Route::get('product/cartDelete',[UserController::class,'CartDelete'])->name('user#cartDelete');

    Route::get('product/transferData',[UserController::class,'transferData'])->name('user#transferData');
    Route::get('product/paymentPage',[UserController::class,'paymentPage'])->name('user#paymentPage');
    Route::post('product/order',[UserController::class,'order'])->name('user#order');

    Route::get('product/orderStatus',[UserController::class,'orderStatus'])->name('user#orderStatus');





});