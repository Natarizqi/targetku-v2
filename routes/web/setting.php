<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\Setting\PesanSistemController;
use App\Http\Controllers\Web\Setting\PengaturanTampilanController;
use App\Http\Controllers\Web\Setting\TermController;
use App\Http\Controllers\Web\Setting\PaketSubscribeController;
use App\Http\Controllers\Web\Setting\PaketSubscribeManajemenController;
use App\Http\Controllers\Web\Setting\PromosiProdukController;
use App\Http\Controllers\Web\Setting\PremiumBonusController;
use App\Http\Controllers\Web\Setting\PremiumBonusFileLampiranController;
use App\Http\Controllers\Web\Setting\PanduanSistemController;
use App\Http\Controllers\Web\Setting\PanduanSistemFileLampiranController;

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


Route::group(['prefix' => 'setting', 'middleware' => ['auth', 'checkpermission', 'checkuserexpired']], function () {
    // Pesan Sistem
    Route::group(['prefix' => 'pesan-sistem'], function () {
        Route::get('/', [PesanSistemController::class, 'index'])->name('setting.pesan-sistem.index');
        Route::post('store', [PesanSistemController::class, 'store'])->name('setting.pesan-sistem.store');
        Route::get('{id}/edit', [PesanSistemController::class, 'edit'])->name('setting.pesan-sistem.edit');
        Route::put('{id}/update', [PesanSistemController::class, 'update'])->name('setting.pesan-sistem.update');
        Route::delete('{id}/destroy', [PesanSistemController::class, 'destroy'])->name('setting.pesan-sistem.destroy');
    });

    //Term
    Route::group(['prefix' => 'term'], function () {
        Route::get('/', [TermController::class, 'index'])->name('setting.term.index');
        Route::get('{id}/show', [TermController::class, 'show'])->name('setting.term.show');
        Route::post('store', [TermController::class, 'store'])->name('setting.term.store');
        Route::get('{id}/edit', [TermController::class, 'edit'])->name('setting.term.edit');
        Route::put('{id}/update', [TermController::class, 'update'])->name('setting.term.update');
        Route::delete('{id}/destroy', [TermController::class, 'destroy'])->name('setting.term.destroy');
    });

    //Setting
    Route::group(['prefix' => 'pengaturan-tampilan'], function () {
        Route::get('/', [PengaturanTampilanController::class, 'index'])->name('pengaturan-tampilan.index');
        Route::get('{id}/show', [PengaturanTampilanController::class, 'show'])->name('pengaturan-tampilan.show');
        Route::get('{id}/edit', [PengaturanTampilanController::class, 'edit'])->name('pengaturan-tampilan.edit');
        Route::post('{parameter}/upload', [PengaturanTampilanController::class, 'upload'])->name('pengaturan-tampilan.upload');
        Route::delete('{parameter}/delete', [PengaturanTampilanController::class, 'delete'])->name('pengaturan-tampilan.delete');
    });

    //setting subscribe
    Route::group(['prefix' => 'paket-subscribe'], function () {
        Route::get('/', [PaketSubscribeController::class, 'index'])->name('setting.paket-subscribe.index');
        Route::post('store', [PaketSubscribeController::class, 'store'])->name('setting.paket-subscribe.store');
        Route::get('{id}/edit', [PaketSubscribeController::class, 'edit'])->name('setting.paket-subscribe.edit');
        Route::put('{id}/update', [PaketSubscribeController::class, 'update'])->name('setting.paket-subscribe.update');
        Route::delete('{id}/destroy', [PaketSubscribeController::class, 'destroy'])->name('setting.paket-subscribe.destroy');
    });

    Route::group(['prefix' => 'paket-subscribe-manajemen'], function () {
        Route::get('/', [PaketSubscribeManajemenController::class, 'index'])->name('setting.paket-subscribe-manajemen.index');
        Route::post('store', [PaketSubscribeManajemenController::class, 'store'])->name('setting.paket-subscribe-manajemen.store');
        Route::get('{id}/edit', [PaketSubscribeManajemenController::class, 'edit'])->name('setting.paket-subscribe-manajemen.edit');
        Route::put('{id}/update', [PaketSubscribeManajemenController::class, 'update'])->name('setting.paket-subscribe-manajemen.update');
        Route::delete('{id}/destroy', [PaketSubscribeManajemenController::class, 'destroy'])->name('setting.paket-subscribe-manajemen.destroy');
    });

    // Route Promosi
    Route::group(['prefix' => 'promosi-produk'], function () {
        Route::get('/', [PromosiProdukController::class, 'index'])->name('promosi-produk.index');
        Route::post('store', [PromosiProdukController::class, 'store'])->name('promosi-produk.store');
        Route::get('{id}/edit', [PromosiProdukController::class, 'edit'])->name('promosi-produk.edit');
        Route::put('{id}/update', [PromosiProdukController::class, 'update'])->name('promosi-produk.update');
        Route::delete('{id}/destroy', [PromosiProdukController::class, 'destroy'])->name('promosi-produk.destroy');

        Route::post('file-upload', [PromosiProdukController::class, 'uploadFile'])->name('promosi-produk.file-upload.store');
        Route::delete('file-upload', [PromosiProdukController::class, 'hapusFile'])->name('promosi-produk.file-upload.destroy');
        Route::delete('{id}/file-upload', [PromosiProdukController::class, 'hapusFileMain'])->name('promosi-produk.file-upload-main.destroy');
    });

    Route::get('thumbnail-promosi-produk/{fileName?}', [PromosiProdukController::class, 'showFileMain'])->name('promosi-produk.thumbnail.show');

    // Route Premium Bonus
    Route::group(['prefix' => 'premium-bonus'], function () {
        Route::get('/', [PremiumBonusController::class, 'index'])->name('premium-bonus.index');
        Route::post('store', [PremiumBonusController::class, 'store'])->name('premium-bonus.store');
        Route::get('{id}/edit', [PremiumBonusController::class, 'edit'])->name('premium-bonus.edit');
        Route::put('{id}/update', [PremiumBonusController::class, 'update'])->name('premium-bonus.update');
        Route::delete('{id}/destroy', [PremiumBonusController::class, 'destroy'])->name('premium-bonus.destroy');

        Route::post('file-upload', [PremiumBonusController::class, 'uploadFile'])->name('premium-bonus.file-upload.store');
        Route::delete('file-upload', [PremiumBonusController::class, 'hapusFile'])->name('premium-bonus.file-upload.destroy');
        Route::delete('{id}/file-upload', [PremiumBonusController::class, 'hapusFileMain'])->name('premium-bonus.file-upload-main.destroy');

        Route::post('lampiran-file', [PremiumBonusFileLampiranController::class, 'uploadLampiranFile'])->name('premium-bonus.lampiran-file.store');
        Route::delete('lampiran-file', [PremiumBonusFileLampiranController::class, 'hapusLampiranFile'])->name('premium-bonus.lampiran-file.destroy');
        Route::delete('{id}/lampiran-file', [PremiumBonusFileLampiranController::class, 'hapusLampiranFileMain'])->name('premium-bonus.lampiran-file-main.destroy');
    });

    Route::get('lampiran-file-premium-bonus/{fileName?}', [PremiumBonusFileLampiranController::class, 'showLampiranMain'])->name('premium-bonus.lampian-file-main.show');
    Route::get('thumbnail-premium-bonus/{fileName?}', [PremiumBonusController::class, 'showFileMain'])->name('premium-bonus.thumbnail.show');

    // Route Panduan Sistem
    Route::group(['prefix' => 'panduan-sistem'], function () {
        Route::get('/', [PanduanSistemController::class, 'index'])->name('panduan-sistem.index');
        Route::post('store', [PanduanSistemController::class, 'store'])->name('panduan-sistem.store');
        Route::get('{id}/edit', [PanduanSistemController::class, 'edit'])->name('panduan-sistem.edit');
        Route::put('{id}/update', [PanduanSistemController::class, 'update'])->name('panduan-sistem.update');
        Route::delete('{id}/destroy', [PanduanSistemController::class, 'destroy'])->name('panduan-sistem.destroy');

        Route::post('file-upload', [PanduanSistemController::class, 'uploadFile'])->name('panduan-sistem.file-upload.store');
        Route::delete('file-upload', [PanduanSistemController::class, 'hapusFile'])->name('panduan-sistem.file-upload.destroy');
        Route::delete('{id}/file-upload', [PanduanSistemController::class, 'hapusFileMain'])->name('panduan-sistem.file-upload-main.destroy');

        Route::post('lampiran-file', [PanduanSistemFileLampiranController::class, 'uploadLampiranFile'])->name('panduan-sistem.lampiran-file.store');
        Route::delete('lampiran-file', [PanduanSistemFileLampiranController::class, 'hapusLampiranFile'])->name('panduan-sistem.lampiran-file.destroy');
        Route::delete('{id}/lampiran-file', [PanduanSistemFileLampiranController::class, 'hapusLampiranFileMain'])->name('panduan-sistem.lampiran-file-main.destroy');
    });

    Route::get('lampiran-file-panduan-sistem/{fileName?}', [PanduanSistemFileLampiranController::class, 'showLampiranMain'])->name('panduan-sistem.lampian-file-main.show');
    Route::get('thumbnail-panduan-sistem/{fileName?}', [PanduanSistemController::class, 'showFileMain'])->name('panduan-sistem.thumbnail.show');
});
