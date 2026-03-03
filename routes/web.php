<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Frontend\HomeController as FrontendHomeController;
use Illuminate\Support\Facades\Route;


//website routes
Route::get('/',[FrontendHomeController::class,'home'])->name('website.home');







//admin panel routes
Route::group(['prefix' => 'admin'], function () {

    Route::get('/login',[AuthController::class,'loginForm'])->name('login');

    Route::post('/login/submit',[AuthController::class,'loginSubmit'])->name('login.submit');

    Route::group(['middleware'=>['auth']], function(){

        Route::get('/',[HomeController::class,'home'])->name('home');

        Route::get('/category/list',[CategoryController::class,'list'])->name('category.list');

        Route::get('/category/create-form',[CategoryController::class,'createForm'])->name('category.create.form');

        Route::post('/category/submit',[CategoryController::class,'storeCategory'])->name('category.store');

        Route::get('/category/delete/{cat_id}',[CategoryController::class,'deleteCategory'])->name('category.delete');

        Route::get('category/view/{cat_id}',[CategoryController::class,'viewCategory'])->name('category.view');

        Route::get('/product/list',[ProductController::class,'list'])->name('product.list');

        Route::get('/product/form',[ProductController::class,'form'])->name('product.form');

        Route::post('/product/submit',[ProductController::class,'store'])->name('product.store');

        Route::get('/product/delete/{p_id}',[ProductController::class,'delete'])->name('product.delete');

        Route::get('/customer/list',[CustomerController::class,'list'])->name('customer.list');

        Route::get('/customer/form',[CustomerController::class,'form'])->name('customer.form');

        Route::post('/customer/submit',[CustomerController::class,'store'])->name('customer.store');

        Route::get('/customer/delete/{c_id}',[CustomerController::class,'delete'])->name('customer.delete');

        Route::get('/customer/view/{c_id}',[CustomerController::class,'view'])->name('customer.view');

        Route::get('/customer/edit/{c_id}',[CustomerController::class,'edit'])->name('customer.edit');

        Route::post('/customer/update/{c_id}',[CustomerController::class,'update'])->name('customer.update');

});
});