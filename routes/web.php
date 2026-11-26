<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Sendy Prayogo',
        'kelas' => 'TSM-00',
        'nim'   => '0123456789',
    ]);
});

Route::view('/contact', 'pages.contact');

// Product Routes (CRUD Lengkap)
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product/store', [ProductController::class, 'store']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// Resource Controller Category
Route::resource('/category', CategoryController::class);

// Rute Tambahan
Route::get('/sapa', [SapaController::class, 'index']);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/profile', function () {
    return view('pages.profile');
});
Route::get('/home', function () {
    return view('pages.home', ['nim' => '707082400128']);
});
Route::get('/latihan', function () {
    return view('pages.latihan', ['matakuliah' => ['Pemrograman Web', 'Basis Data', 'UI/UX']]);
});
Route::post('/contact', function (Request $request) {
    return view('pages.contact', ['data' => $request->all()]);
});
