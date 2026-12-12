<?php

use App\Http\Controllers\Api\ProdukApiController;
use Illuminate\Support\Facades\Route;

Route::get('/produks', [ProdukApiController::class, 'index']);
Route::get('/produks/{id}', [ProdukApiController::class, 'show'])->whereNumber('id');