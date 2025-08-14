<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckFromName;
use Illuminate\Support\Facades\Route;

Route::get('/',[App\Http\Controllers\HomeController::class,'index']);
Route::get('/products',[App\Http\Controllers\ProductsController::class,'index'])->name('products.index');
Route::get('/products/{id}',[App\Http\Controllers\ProductsController::class,'show']);
Route::get('/contact', [App\Http\Controllers\ContactController::class,'index']);
Route::post('/send-message', [App\Http\Controllers\ContactController::class,'SendMessage']);
Route::prefix('auth')->group(function(){
    Route::get('login',[AuthController::class,'login'])->name('auth.login');
    Route::post('login',[AuthController::class,'loginSubmit'])->name('login.submit');
    Route::post('Logout',[AuthController::class,'logout'])->name('auth.logout');
    
    Route::get('register',[AuthController::class,'register'])->name('auth.register');
    Route::post('register',[AuthController::class,'createUser'])->name('auth.create.user');
});