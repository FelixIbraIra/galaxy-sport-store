<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\PaymentCallbackController;

// Route bawaan Laravel 
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint ini yang akan "ditelepon" oleh Midtrans
Route::post('/midtrans/callback', [PaymentCallbackController::class, 'receive']);