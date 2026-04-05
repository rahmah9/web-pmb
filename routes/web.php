<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cdashboard;
use App\Http\Controllers\PendaftarController; // <-- WAJIB DITAMBAHKAN
use App\Http\Controllers\TPAController;
use App\Http\Controllers\BiayaTPAController;
use App\Http\Controllers\BiayaDUController;
use App\Http\Controllers\DaftarUlangController;

// dashboard utama
Route::get('/', function () {
    return view('dashboard');
});

// form pendaftaran
Route::get('/form-pendaftaran', [PendaftaranController::class, 'showForm'])
    ->name('form.pendaftaran');

Route::post('/pendaftaran/store', [PendaftaranController::class, 'store'])
    ->name('pendaftaran.store');

// ajax wilayah
Route::get('/get-kabupaten/{id}', [PendaftaranController::class, 'getKabupaten']);
Route::get('/get-kecamatan/{id}', [PendaftaranController::class, 'getKecamatan']);
Route::get('/get-kelurahan/{id}', [PendaftaranController::class, 'getKelurahan']);

// login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/process', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// dashboard statistik 
Route::get('/admin/statistik', [Cdashboard::class, 'index'])
    ->middleware('auth.admin')
    ->name('admin.statistik');

// pendaftar
Route::delete('/pendaftar/{id}', [PendaftaranController::class, 'destroy'])->name('pendaftar.destroy');

// 🔵 Nilai TPA
Route::get('/nilai-tpa/{id}', [TPAController::class, 'show'])->name('tpa.show');
Route::post('/nilai-tpa/{id}/update', [TPAController::class, 'update'])->name('tpa.update');

// 🟢 Biaya TPA
Route::get('/biaya-tpa/{id}', [BiayaTPAController::class, 'show'])->name('biayatpa.show');
Route::post('/biaya-tpa/{id}/update', [BiayaTPAController::class, 'update'])->name('biayatpa.update');

// 🟡 Biaya Daftar Ulang (DU)
Route::get(
    '/admin/pendaftar/{id}/biaya-du',
    [BiayaDUController::class, 'show']
)->name('admin.pendaftar.biayadu.show');

Route::post(
    '/admin/pendaftar/{id}/biaya-du',
    [BiayaDUController::class, 'update']
)->name('admin.pendaftar.biayadu.update');
Route::get(
    '/admin/pendaftar/{id}/biaya-du',
    [BiayaDUController::class, 'show']
)->name('admin.pendaftar.biayadu.show');
Route::get(
    '/admin/pendaftar/{id}/biaya-du',
    [BiayaDUController::class, 'show']
)->name('biayadu.show');

Route::post(
    '/admin/pendaftar/{id}/biaya-du',
    [BiayaDUController::class, 'update']
)->name('biayadu.update');



// 🟣 Daftar Ulang
Route::get('/pendaftar/daftarUlang/{id}', [DaftarUlangController::class, 'show'])->name('admin.daftarUlang.show');
Route::post('/pendaftar/daftarUlang/{id}/update', [DaftarUlangController::class, 'update'])->name('admin.daftarUlang.update');

// excell//
Route::get('/admin/pendaftar/export', [PendaftaranController::class, 'export'])->name('pendaftar.export');

Route::get('/admin/pendaftar', [PendaftaranController::class, 'index'])
    ->name('admin.pendaftar.index');

    Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
