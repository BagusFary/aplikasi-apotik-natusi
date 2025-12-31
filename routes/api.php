<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\StrukController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/obat/stock', [ApiController::class, 'checkStock']);
Route::get('/obat/{id}/stock', [ApiController::class, 'checkStockById']);