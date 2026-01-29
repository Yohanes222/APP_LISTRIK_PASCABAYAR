<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenggunaanController;
use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\DaftarPelangganController;

//hanya bisa di akses ketika blm login
Route::middleware(['guest:web', 'guest:pelanggan'])->group(function () {

    Route::get('/', function () {
        return view('halaman.welcome');
    })->name('welcome');
    //
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'adminLogin'])->name('admin.login');

    Route::get('/login/pelanggan', [LoginController::class, 'indexPelangganLogin'])->name('login.pelanggan');
    Route::post('/login/pelanggan', [LoginController::class, 'pelangganLogin'])->name('pelanggan.login');

    Route::get('/daftar', [DaftarPelangganController::class, 'register']);
    Route::post('/daftar/actionDaftar', [DaftarPelangganController::class, 'store']);
});


Route::middleware(['auth:web', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);
    // Tarif
    Route::get('/tarif', [TarifController::class, 'index']);
    Route::get('/tarif/create', [TarifController::class, 'create']);
    Route::post('/tarif/store', [TarifController::class, 'store']);
    Route::get('/tarif/edit/{id}', [TarifController::class, 'edit']);
    Route::put('/tarif/update/{id}', [TarifController::class, 'update']);
    Route::delete('/tarif/delete/{id}', [TarifController::class, 'destroy']);

    // Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy']);

    // Penggunaan
    Route::get('/penggunaan', [PenggunaanController::class, 'index']);
    Route::get('/penggunaan/create', [PenggunaanController::class, 'create']);
    Route::get('/penggunaan/edit/{id}', [PenggunaanController::class, 'edit']);
    Route::put('/penggunaan/update/{id}', [PenggunaanController::class, 'update']);
    Route::post('/penggunaan/store', [PenggunaanController::class, 'store']);
    Route::delete('/penggunaan/delete/{id}', [PenggunaanController::class, 'destroy']);

    // Tagihan
    Route::post('/tagihan/store/{id_penggunaan}', [TagihanController::class, 'store']);
    // Admin download bukti pembayaran
    Route::get('/admin/pembayaran/download/{id}', [PembayaranController::class, 'downloadBukti']);
    // Admin verifikasi (approve/reject)
    Route::post('/admin/pembayaran/verifikasi/{id}', [PembayaranController::class, 'verifikasiBukti']);
});


Route::middleware(['auth:pelanggan', 'pelanggan'])->group(function () {

    Route::get('/dashboard/pelanggan', [PelangganController::class, 'pelangganDashboard']);

    Route::get('/pembayaran/pelanggan', [PembayaranController::class, 'index']);
    Route::get('/pembayaran/pelanggan/struk/{id}', [PembayaranController::class, 'struk']);
    Route::get('/pembayaran/pelanggan/{id}', [TagihanController::class, 'tagihanPelanggan']);
    Route::post('/pembayaran/pelanggan/{id}', [TagihanController::class, 'bayarPelanggan']);
    // ROUTE BAYAR BARU (Upload + Bayar Langsung)
    Route::post('/bayar/{id}', [PembayaranController::class, 'bayar'])->name('bayar');
    Route::post('/upload-bukti/{id}', [PembayaranController::class, 'uploadBukti'])->name('upload.bukti');
    Route::post('/verifikasi-bukti/{id}', [PembayaranController::class, 'verifikasiBukti'])->name('verifikasi.bukti');
});

Route::post('/logout', [LoginController::class, 'logout']);
Route::post('/logout/pelanggan', [LoginController::class, 'logoutPelanggan']);
