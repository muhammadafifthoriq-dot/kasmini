<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasMiniController;

Route::redirect('/', '/kasmini');

Route::get('/kasmini', [KasMiniController::class, 'index'])
->name('kasmini.index');

Route::get('/kasmini/tambah', [KasMiniController::class, 'create'])
->name('kasmini.create');

Route::post('/kasmini', [KasMiniController::class, 'store'])
->name('kasmini.store');

Route::get('/kasmini/laporan', [KasMiniController::class, 'laporan'])
->name('kasmini.laporan');

Route::get('/kasmini/riwayat', [KasMiniController::class, 'riwayat'])
->name('kasmini.riwayat');

// Edit, Update, dan Hapus
Route::get('/kasmini/{transaksi}/edit', [KasMiniController::class, 'edit'])
->name('kasmini.edit');

Route::put('/kasmini/{transaksi}', [KasMiniController::class, 'update'])
->name('kasmini.update');

Route::delete('/kasmini/{transaksi}', [KasMiniController::class, 'destroy'])
->name('kasmini.destroy');