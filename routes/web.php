<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/buku');
});

Route::get('/kontak', function () {
    return 'Halaman Kontak';
});

Route::resource('buku', BukuController::class);