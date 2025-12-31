<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StrukController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transaksi/{id}/cetak', [StrukController::class, 'cetakStruk'])->name('struk.cetak');
