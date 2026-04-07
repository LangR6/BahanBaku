<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanBakuController;

Route::get('/bahan-baku', [BahanBakuController::class, 'tampilkan']);

Route::get('/', function () {
    return view('welcome');
});
