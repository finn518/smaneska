<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\ContactController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/info', function () {
    return view('info');
})->name('info');

Route::get('/kewajiban', function () {
    return view('kewajiban');
})->name('kewajiban');

Route::get('/larangan', function () {
    return view('larangan');
})->name('larangan');

Route::get('/list-pelanggaran', function () {
    return view('list-pelanggaran');
})->name('list-pelanggaran');

Route::get('/masuk', function () {
    return view('masuk');
})->name('masuk');

Route::get('/profilsekolah', function () {
    return view('profilsekolah');
})->name('profilsekolah');

Route::get('/visi-misi', function () {
    return view('visi-misi');
})->name('visi-misi');

Route::get('/struktur', function () {
    return view('struktur');
})->name('struktur');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Routes yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {

    // Rekapitulasi & Pelanggaran
    Route::get('/rekapitulasi', [PelanggaranController::class, 'index'])->name('rekapitulasi');
    Route::post('/pelanggaran', [PelanggaranController::class, 'store'])->name('pelanggaran.store');

});

require __DIR__ . '/auth.php';
