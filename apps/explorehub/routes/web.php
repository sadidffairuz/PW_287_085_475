<?php

use App\Http\Controllers\ProgramController;
use App\Models\Program;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ExploreHub — Unified Web Routes (Week 1–7 + Week 9–13)
|--------------------------------------------------------------------------
| Semua halaman berjalan dalam SATU server Laravel (`php artisan serve`).
| - /           : Beranda ExploreHub (katalog dari database)
| - /program    : CRUD Program, Validasi & Upload Gambar (Week 9–12)
| - /integrasi  : Integrasi Fetch API, JWT, FormData & Inspector (Week 13)
| - /maps       : Peta Eksplorasi Interaktif Leaflet
| - /booking    : Formulir Booking
*/

Route::get('/', function () {
    $programs = Program::all();
    return view('home', compact('programs'));
})->name('home');

Route::get('/integrasi', function () {
    return view('integrasi');
})->name('integrasi');

Route::get('/maps', function () {
    return view('maps');
})->name('maps');

Route::get('/booking', function () {
    return view('booking');
})->name('booking');

// Week 9–12: CRUD Program Management (ProgramController)
Route::resource('program', ProgramController::class)->whereNumber('program');
