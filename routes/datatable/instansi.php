<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Datatables\Instansi\DataInstansiDatatable;
use App\Http\Controllers\Datatables\Instansi\DataKaryawanDatatable;
use App\Http\Controllers\Datatables\Instansi\DataManajemenDatatable;
use App\Http\Controllers\Datatables\Instansi\ForumDatatable;
use App\Http\Controllers\Datatables\Instansi\EDokumenDatatable;
use App\Http\Controllers\Datatables\Instansi\MasterJabatanPegawaiDatatable;
use App\Http\Controllers\Datatables\Instansi\MasterUnitKerjaDatatable;

Route::group(['middleware' => ['auth', 'checkpermission', 'checkuserexpired']], function () {
    Route::post('data-instansi-datatable', DataInstansiDatatable::class)->name('data-instansi.datatable');
    Route::post('data-manajemen-datatable', DataManajemenDatatable::class)->name('data-manajemen.datatable');
    Route::post('data-karyawan-datatable', DataKaryawanDatatable::class)->name('data-karyawan.datatable');
    Route::post('forum-datatable', ForumDatatable::class)->name('forum.datatable');
    Route::post('e-dokumen-datatable', EDokumenDatatable::class)->name('e-dokumen.datatable');
    Route::post('master-jabatan-pegawai-datatable', MasterJabatanPegawaiDatatable::class)->name('data-pegawai.jabatan.datatable');
    Route::post('master-unit-kerja-datatable', MasterUnitKerjaDatatable::class)->name('data-pegawai.unit-kerja.datatable');
});
