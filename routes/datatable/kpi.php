<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Datatables\Kpi\DataKpiDatatable;
use App\Http\Controllers\Datatables\Kpi\ListProgramKerjaDatatable;
use App\Http\Controllers\Datatables\Kpi\MasterAreaKinerjaUtamaDatatable;
use App\Http\Controllers\Datatables\Kpi\MasterNamaKpiDatatable;

Route::middleware(['auth', 'checkpermission', 'checkuserexpired'])->group(function () {
    Route::post('data-kpi-datatable', DataKpiDatatable::class)->name('data-kpi.datatable');

    Route::post('area-kinerja-utama-datatable', MasterAreaKinerjaUtamaDatatable::class)->name('area-kinerja-utama.datatable');
    Route::post('nama-kpi-datatable/{kategori}', MasterNamaKpiDatatable::class)->name('area-kinerja-utama.nama-kpi.datatable');

    Route::post('data-kpi-datatable/{id}/list-program-kerja', ListProgramKerjaDatatable::class)->name('data-kpi.list-program-kerja.datatable');
});
