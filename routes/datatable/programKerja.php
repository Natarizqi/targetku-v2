<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Datatables\ProgramKerja\KpiProkerDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\LaporanKpiDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\LaporanSemuaProgramKerjaDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\MasterJenisPekerjaanDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\MasterPrioritasPekerjaanDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\PekerjaanDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\SemuaProgramKerjaDatatable;
use App\Http\Controllers\Datatables\ProgramKerja\UnitKerjaProkerDatatable;

Route::middleware(['auth', 'checkpermission', 'checkuserexpired'])->group(function () {
    // Master
    Route::post('jenis-pekerjaan-datatable', MasterJenisPekerjaanDatatable::class)->name('jenis-pekerjaan.datatable');
    Route::post('prioritas-pekerjaan-datatable', MasterPrioritasPekerjaanDatatable::class)->name('prioritas-pekerjaan.datatable');
});

Route::group(['prefix' => 'program-kerja', 'middleware' => ['auth', 'checkpermission', 'checkuserexpired']], function () {
    // Semua Program Kerja
    Route::post('semua-program-kerja-datatable', SemuaProgramKerjaDatatable::class)->name('program-kerja.semua.datatable');

    // Laporan Semua Program Kerja
    Route::post('laporan-program-kerja-datatable', LaporanSemuaProgramKerjaDatatable::class)->name('program-kerja.laporan-program-kerja.datatable');
    Route::post('laporan-kpi-datatable', LaporanKpiDatatable::class)->name('program-kerja.laporan-kpi.datatable');

    // Per Program Kerja
    Route::group(['prefix' => '{programKerjaId}'], function () {
        Route::post('pekerjaan-datatable', PekerjaanDatatable::class)->name('program-kerja.pekerjaan.datatable');
        Route::post('kpi-datatable', KpiProkerDatatable::class)->name('program-kerja.kpi.datatable');
        Route::post('unit-kerja-datatable', UnitKerjaProkerDatatable::class)->name('program-kerja.unit-kerja.datatable');
    });
});
