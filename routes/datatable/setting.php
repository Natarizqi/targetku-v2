<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Datatables\Setting\PesanSistemDatatable;
use App\Http\Controllers\Datatables\Setting\TermDatatable;
use App\Http\Controllers\Datatables\Setting\PaketSubscribeDatatable;
use App\Http\Controllers\Datatables\Setting\RiwayatSubscribeDatatable;
use App\Http\Controllers\Datatables\Setting\PromosiProdukDatatable;
use App\Http\Controllers\Datatables\Setting\PremiumBonusDatatable;
use App\Http\Controllers\Datatables\Setting\PanduanSistemDatatable;

Route::group(['prefix' => 'setting', 'middleware' => ['auth', 'checkpermission', 'checkuserexpired']], function () {
    Route::post('pesan-sistem-datatable', PesanSistemDatatable::class)->name('setting.pesan-sistem.datatable');
    Route::post('term-datatable', TermDatatable::class)->name('setting.term.datatable');
    Route::post('paket-subscribe-datatable', PaketSubscribeDatatable::class)->name('setting.paket-subscribe.datatable');
    Route::post('paket-subscribe-riwayat-datatable', RiwayatSubscribeDatatable::class)->name('setting.paket-subscribe.riwayat-datatable');
    Route::post('promosi-produk-datatable', PromosiProdukDatatable::class)->name('promosi-produk.datatable');
    Route::post('premium-bonus-datatable', PremiumBonusDatatable::class)->name('premium-bonus.datatable');
    Route::post('panduan-sistem-datatable', PanduanSistemDatatable::class)->name('panduan-sistem.datatable');
});
