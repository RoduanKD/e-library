<?php

use App\Http\Controllers\Api\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('auth/register', RegisterController::class);

Route::get('user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
