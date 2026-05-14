<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Halo, ini halaman utama';
});

Route::get('/about', function () {
    return 'Ini halaman about';
});

Route::get('/user/{nama}', function ($nama) {
    return 'Halo user: ' . $nama;
});

Route::get('/umur/{angka}', function ($angka) {
    return 'Umur kamu: ' . $angka;
});

Route::get('/kampus/{nama}/{jurusan}', function ($nama, $jurusan) {
    return 'Nama Kampus: ' . $nama . ' | Jurusan: ' . $jurusan;
});
