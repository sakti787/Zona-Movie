<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieApiController;

// Rute untuk mendapatkan daftar gambar film populer
Route::get('/movies/popular-images', [MovieApiController::class, 'popularImages']);

// Rute default untuk user (jika menggunakan otentikasi API)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});