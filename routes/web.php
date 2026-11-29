<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/sapa', [SapaController::class, 'index']);

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Sendy Prayogo',
        'kelas' => 'TSM-00',
        'nim' => '0123456789',
    ]);
});

Route::view('/contact', 'pages.contact');

// PRODUCT
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

Route::post('/product/store', [ProductController::class, 'store']);

Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::get('/product/{id}', [ProductController::class, 'show']);

// CATEGORY
Route::resource('/category', CategoryController::class);

// LATIHAN
Route::get('/latihan', function () {
    $matakuliah = [
        'Pemrograman Web',
        'Basis Data',
        'UI/UX'
    ];

    return view('pages.latihan', [
        'matakuliah' => $matakuliah
    ]);
});

// Route::get('/product', function (){
//     $product = [
//         [1,'Laptop', 10, 7500000],
//         [2,'Mouse', 25, 150000],
//         [3,'Keyboard', 15, 300000],
//         [4,'Monitor', 8, 1800000],
//     ];

//     return view('pages.product', [
//         'product' => $product,
//     ]);
// });