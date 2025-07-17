<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/user', [UserController::class, 'getuser']);


Route::apiResource('product', ProductController::class);



Route::middleware('auth:api')->group(function () {
    Route::post('/signout', [UserController::class, 'signout']);
    Route::get('/users', [UserController::class, 'getusers'])->middleware('CheckUserRole');;
    Route::post('/user/addproduct/{id}', [UserController::class, 'AddProductUser']);
    Route::get('/user/order', [UserController::class, 'userorder']);
    Route::post('/user/orderproduct/{id}', [UserController::class, 'orderproduct']);
});

Route::post('/user/register', [UserController::class, 'register']);
Route::post('/user/login', [UserController::class, 'login']);
