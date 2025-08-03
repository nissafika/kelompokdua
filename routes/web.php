<?php
use App\Http\contrllers\kategoriControllers;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenerbitController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('kategori', kategoriControllers::class);
Route::resource('penerbit', PenerbitController::class);
Route::resource('buku', BukuController::class);
