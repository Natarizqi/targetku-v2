<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\Home\HomeController;
use App\Http\Controllers\Web\Home\ListPremiumBonusController;
use App\Http\Controllers\Web\Home\ListPromosiProdukController;
use App\Http\Controllers\Web\Home\ListPanduanSistemController;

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

Route::get('/', [HomeController::class, 'index'])->name('landing.index')->middleware('guest');

Route::middleware(['auth', 'checkuserexpired'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('home.index');
});

Route::group(['middleware' => ['auth', 'checkpermission']], function () {
    Route::get('/list-premium-bonus', [ListPremiumBonusController::class, 'index'])->name('list-premium-bonus.index');
    Route::get('/list-promosi-produk', [ListPromosiProdukController::class, 'index'])->name('list-promosi-produk.index');
    Route::get('/list-panduan-sistem', [ListPanduanSistemController::class, 'index'])->name('list-panduan-sistem.index');
});
