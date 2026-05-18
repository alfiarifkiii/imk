<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Kasir (protected)
Route::middleware('auth')->group(function () {
    Route::get('/kasir',            [KasirController::class,     'index'])->name('kasir.index');
    Route::post('/transaksi',       [TransactionController::class,'store'])->name('transaksi.store');
    Route::get('/laporan',          [TransactionController::class,'laporan'])->name('laporan');
    Route::get('/menu',             [MenuItemController::class,  'index'])->name('menu.index');
    Route::post('/menu',            [MenuItemController::class,  'store'])->name('menu.store');
    Route::delete('/menu/{menuItem}',[MenuItemController::class, 'destroy'])->name('menu.destroy');
});