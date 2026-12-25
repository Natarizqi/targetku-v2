<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\Kpi\DataKpiController;
use App\Http\Controllers\Web\Kpi\DetailKpiController;
use App\Http\Controllers\Web\Kpi\MasterAreaKinerjaUtamaController;
use App\Http\Controllers\Web\Kpi\MasterNamaKpiController;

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

Route::middleware(['auth', 'checkpermission', 'checkuserexpired'])->group(function () {
    Route::group(['prefix' => 'data-kpi'], function () {
        Route::get('/', [DataKpiController::class, 'index'])->name('data-kpi.index');
        Route::get('/export-excel', [DataKpiController::class, 'exportExcel'])->name('data-kpi.export-excel');
        Route::get('/export-pdf', [DataKpiController::class, 'exportPdf'])->name('data-kpi.export-pdf');
        Route::post('store', [DataKpiController::class, 'store'])->name('data-kpi.store');
        Route::get('{id}/edit', [DataKpiController::class, 'edit'])->name('data-kpi.edit');
        Route::put('{id}/update', [DataKpiController::class, 'update'])->name('data-kpi.update');
        Route::delete('{id}/destroy', [DataKpiController::class, 'destroy'])->name('data-kpi.destroy');

        Route::post('/list-program-kerja', [DataKpiController::class, 'listProgramKerja'])->name('data-kpi.list-program-kerja.show');

        // Per KPI
        Route::group(['prefix' => '{kpiId}'], function () {
            // Lihat KPI
            Route::get('/detail', [DetailKpiController::class, 'index'])->name('data-kpi.detail.index');
            Route::get('/edit-hasil', [DetailKpiController::class, 'editHasil'])->name('data-kpi.detail.edit');
            Route::put('/update-hasil', [DetailKpiController::class, 'updateHasil'])->name('data-kpi.detail.update');

            // Program Kerja KPI
            Route::post('program-kerja/store', [DetailKpiController::class, 'storeProgramKerja'])->name('data-kpi.program-kerja.store');
            Route::delete('program-kerja/{programKerja}/destroy', [DetailKpiController::class, 'destroyProgramKerja'])->name('data-kpi.program-kerja.destroy');
        });
    });

    // Master Area Kinerja Utama
    Route::group(['prefix' => 'master-area-kinerja-utama'], function () {
        Route::get('/', [MasterAreaKinerjaUtamaController::class, 'index'])->name('area-kinerja-utama.index');
        Route::post('store', [MasterAreaKinerjaUtamaController::class, 'store'])->name('area-kinerja-utama.store');
        Route::get('{id}/edit', [MasterAreaKinerjaUtamaController::class, 'edit'])->name('area-kinerja-utama.edit');
        Route::put('{id}/update', [MasterAreaKinerjaUtamaController::class, 'update'])->name('area-kinerja-utama.update');
        Route::delete('{id}/destroy', [MasterAreaKinerjaUtamaController::class, 'destroy'])->name('area-kinerja-utama.destroy');

        Route::post('list', [MasterAreaKinerjaUtamaController::class, 'listAreaKinerjaUtama'])->name('area-kinerja-utama.list.show');

        // Kategori
        Route::group(['prefix' => '{areaKinerjaUtamaId}/nama-kpi'], function () {
            Route::get('/', [MasterNamaKpiController::class, 'index'])->name('area-kinerja-utama.nama-kpi.index');
            Route::post('store', [MasterNamaKpiController::class, 'store'])->name('area-kinerja-utama.nama-kpi.store');
            Route::get('{id}/edit', [MasterNamaKpiController::class, 'edit'])->name('area-kinerja-utama.nama-kpi.edit');
            Route::put('{id}/update', [MasterNamaKpiController::class, 'update'])->name('area-kinerja-utama.nama-kpi.update');
            Route::delete('{id}/destroy', [MasterNamaKpiController::class, 'destroy'])->name('area-kinerja-utama.nama-kpi.destroy');

            Route::post('list', [MasterNamaKpiController::class, 'listNamaKpi'])->name('area-kinerja-utama.nama-kpi.list.show');
        });
    });
});
