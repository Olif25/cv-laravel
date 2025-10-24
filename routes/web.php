<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Tambahkan route ini untuk CV Anda
Route::get('/cv', function () {
    // Perintah ini akan memanggil file 'resources/views/cv.blade.php'
    return view('cv');
});

Route::get('/cv', function () {
    return view('cv');
});

Route::get('/', function () {
    return view('welcome');
});

