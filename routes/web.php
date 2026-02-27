<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/produk/create', [ProdukController::class, 'create']); // form tambah data
Route::post('/produk', [ProdukController::class, 'data']); // tambah data

Route::get('/produk', [ProdukController::class, 'index']); // tampilkan data

Route::get('/produk/{id}/edit', [ProdukController::class, 'edit']); // form update data
Route::put('/produk/{id}', [ProdukController::class, 'update']); // update data

Route::delete('/produk/{id}', [ProdukController::class, 'destroy']); // delete data











// Route::get('/', function () {
//     return view('welcome');
// });

