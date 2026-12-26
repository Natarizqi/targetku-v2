<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\ProgramKerja\MasterJenisPekerjaanController;
use App\Http\Controllers\Web\ProgramKerja\MasterPrioritasPekerjaanController;
use App\Http\Controllers\Web\ProgramKerja\MasterKategoriProgramKerjaController;

use App\Http\Controllers\Web\ProgramKerja\SemuaProgramKerjaController;
use App\Http\Controllers\Web\ProgramKerja\AktifitasController;
use App\Http\Controllers\Web\ProgramKerja\DokumenController;
use App\Http\Controllers\Web\ProgramKerja\LihatProgramKerjaController;
use App\Http\Controllers\Web\ProgramKerja\PekerjaanController;
use App\Http\Controllers\Web\ProgramKerja\PengaturanController;
use App\Http\Controllers\Web\ProgramKerja\RencanaTerpaduController;
use App\Http\Controllers\Web\ProgramKerja\UsersController;
use App\Http\Controllers\Web\ProgramKerja\BiayaController;
use App\Http\Controllers\Web\ProgramKerja\AnggotaPekerjaanController;
use App\Http\Controllers\Web\ProgramKerja\KpiProkerController;
use App\Http\Controllers\Web\ProgramKerja\LaporanProgramKerjaController;
use App\Http\Controllers\Web\ProgramKerja\UnitKerjaProkerController;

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
    // Master
    Route::group(['prefix' => 'master-jenis-pekerjaan'], function () {
        Route::get('/', [MasterJenisPekerjaanController::class, 'index'])->name('jenis-pekerjaan.index');
        Route::post('store', [MasterJenisPekerjaanController::class, 'store'])->name('jenis-pekerjaan.store');
        Route::get('{id}/edit', [MasterJenisPekerjaanController::class, 'edit'])->name('jenis-pekerjaan.edit');
        Route::put('{id}/update', [MasterJenisPekerjaanController::class, 'update'])->name('jenis-pekerjaan.update');
        Route::delete('{id}/destroy', [MasterJenisPekerjaanController::class, 'destroy'])->name('jenis-pekerjaan.destroy');
    });

    Route::group(['prefix' => 'master-prioritas-pekerjaan'], function () {
        Route::get('/', [MasterPrioritasPekerjaanController::class, 'index'])->name('prioritas-pekerjaan.index');
        Route::post('store', [MasterPrioritasPekerjaanController::class, 'store'])->name('prioritas-pekerjaan.store');
        Route::get('{id}/edit', [MasterPrioritasPekerjaanController::class, 'edit'])->name('prioritas-pekerjaan.edit');
        Route::put('{id}/update', [MasterPrioritasPekerjaanController::class, 'update'])->name('prioritas-pekerjaan.update');
        Route::delete('{id}/destroy', [MasterPrioritasPekerjaanController::class, 'destroy'])->name('prioritas-pekerjaan.destroy');
    });

    // Route::group(['prefix' => 'master-job-role'], function () {
    //     Route::get('/', [MasterKategoriProgramKerjaController::class, 'index'])->name('kategori-program-kerja.index');
    //     Route::post('store', [MasterKategoriProgramKerjaController::class, 'store'])->name('kategori-program-kerja.store');
    //     Route::get('{id}/edit', [MasterKategoriProgramKerjaController::class, 'edit'])->name('kategori-program-kerja.edit');
    //     Route::put('{id}/update', [MasterKategoriProgramKerjaController::class, 'update'])->name('kategori-program-kerja.update');
    //     Route::delete('{id}/destroy', [MasterKategoriProgramKerjaController::class, 'destroy'])->name('kategori-program-kerja.destroy');
    // });
});

Route::group(['prefix' => 'program-kerja', 'middleware' => ['auth', 'checkpermission', 'checkuserexpired']], function () {
    // Semua Program Kerja
    Route::group(['prefix' => 'semua'], function () {
        Route::get('/', [SemuaProgramKerjaController::class, 'index'])->name('program-kerja.semua.index');
        Route::post('store', [SemuaProgramKerjaController::class, 'store'])->name('program-kerja.semua.store');
        Route::get('{id}/edit', [SemuaProgramKerjaController::class, 'edit'])->name('program-kerja.semua.edit');
        Route::put('{id}/update', [SemuaProgramKerjaController::class, 'update'])->name('program-kerja.semua.update');
        Route::patch('{id}/status', [SemuaProgramKerjaController::class, 'updateStatus'])->name('program-kerja.semua.update-status');
        Route::delete('{id}/destroy', [SemuaProgramKerjaController::class, 'destroy'])->name('program-kerja.semua.destroy');

        Route::post('pilihanLeader', [SemuaProgramKerjaController::class, 'pilihanLeader'])->name('program-kerja.semua.pilihan-leader');

        Route::get('export-excel', [SemuaProgramKerjaController::class, 'exportExcel'])->name('program-kerja.semua.export-excel');
        Route::get('export-pdf', [SemuaProgramKerjaController::class, 'exportPdf'])->name('program-kerja.semua.export-pdf');

        Route::post('list-kategori', [SemuaProgramKerjaController::class, 'listKategori'])->name('program-kerja.list-kategori.show');
    });

    // Rencana Terpadu (KPI + Program Kerja + Pekerjaan dalam 1 alur)
    Route::group(['prefix' => 'rencana-terpadu'], function () {
        Route::get('/', [RencanaTerpaduController::class, 'index'])->name('program-kerja.rencana-terpadu.index');
        Route::get('options', [RencanaTerpaduController::class, 'options'])->name('program-kerja.rencana-terpadu.options');
        Route::post('store', [RencanaTerpaduController::class, 'store'])->name('program-kerja.rencana-terpadu.store');
    });

    // Lihat Program Kerja
    Route::group(['prefix' => 'laporan'], function () {
        Route::get('/monev-aktifitas', [LaporanProgramKerjaController::class, 'manajemen'])->name('program-kerja.laporan-by-manajemen.index');
        Route::get('/monev-aktifitas/export-excel', [LaporanProgramKerjaController::class, 'exportExcelManajemen'])->name('program-kerja.laporan-by-manajemen.export-excel');
        Route::get('/monev-aktifitas/export-pdf', [LaporanProgramKerjaController::class, 'exportPdfManajemen'])->name('program-kerja.laporan-by-manajemen.export-pdf');
        Route::get('/program-kerja', [LaporanProgramKerjaController::class, 'programKerja'])->name('program-kerja.laporan-by-program-kerja.index');
        Route::get('/program-kerja/export-excel', [LaporanProgramKerjaController::class, 'exportExcelProgramKerja'])->name('program-kerja.laporan-by-program-kerja.export-excel');
        Route::get('/program-kerja/export-pdf', [LaporanProgramKerjaController::class, 'exportPdfProgramKerja'])->name('program-kerja.laporan-by-program-kerja.export-pdf');
        Route::get('/kpi', [LaporanProgramKerjaController::class, 'kpi'])->name('program-kerja.laporan-by-kpi.index');
        Route::get('/kpi/export-excel', [LaporanProgramKerjaController::class, 'exportExcelKpi'])->name('program-kerja.laporan-by-kpi.export-excel');
        Route::get('/kpi/export-pdf', [LaporanProgramKerjaController::class, 'exportPdfKpi'])->name('program-kerja.laporan-by-kpi.export-pdf');
    });

    // Per Program Kerja
    Route::group(['prefix' => '{programKerjaId}', 'middleware' => ['checkaksesproker']], function () {
        // Lihat Program Kerja
        Route::group(['prefix' => 'lihat'], function () {
            Route::get('/', [LihatProgramKerjaController::class, 'index'])->name('program-kerja.lihat.index');
        });

        // Aktifitas Program Kerja
        Route::group(['prefix' => 'aktifitas'], function () {
            Route::get('/', [AktifitasController::class, 'index'])->name('program-kerja.aktifitas.index');
        });

        // Biaya Program Kerja
        Route::group(['prefix' => 'anggaran'], function () {
            Route::get('/', [BiayaController::class, 'index'])->name('program-kerja.biaya.index');
            Route::get('edit', [BiayaController::class, 'edit'])->name('program-kerja.biaya.edit');
            Route::post('store', [BiayaController::class, 'store'])->name('program-kerja.biaya.store');
        });

        // Dokumen Program Kerja
        Route::group(['prefix' => 'dokumen'], function () {
            Route::get('/', [DokumenController::class, 'index'])->name('program-kerja.dokumen.index');
            Route::get('{id}/show', [DokumenController::class, 'show'])->name('program-kerja.dokumen.show');

            Route::post('upload', [DokumenController::class, 'uploadFilePendukung'])->name('program-kerja.dokumen.upload.store');
            Route::delete('destroy', [DokumenController::class, 'hapusFilePendukung'])->name('program-kerja.dokumen.hapus.destroy');
        });

        // Pekerjaan Program Kerja
        Route::group(['prefix' => 'pekerjaan'], function () {
            Route::get('export-excel', [PekerjaanController::class, 'exportExcel'])->name('program-kerja.pekerjaan.export-excel');
            Route::get('export-pdf', [PekerjaanController::class, 'exportPdf'])->name('program-kerja.pekerjaan.export-pdf');

            Route::get('/', [PekerjaanController::class, 'index'])->name('program-kerja.pekerjaan.index');
            Route::get('kanban-data', [PekerjaanController::class, 'kanbanData'])->name('program-kerja.pekerjaan.kanban-data');
            Route::post('store', [PekerjaanController::class, 'store'])->name('program-kerja.pekerjaan.store');
            Route::get('{id}/show', [PekerjaanController::class, 'show'])->name('program-kerja.pekerjaan.show');
            Route::get('{id}/edit', [PekerjaanController::class, 'edit'])->name('program-kerja.pekerjaan.edit');
            Route::put('{id}/update', [PekerjaanController::class, 'update'])->name('program-kerja.pekerjaan.update');
            Route::patch('{id}/status', [PekerjaanController::class, 'updateStatus'])->name('program-kerja.pekerjaan.update-status');
            Route::delete('{id}/destroy', [PekerjaanController::class, 'destroy'])->name('program-kerja.pekerjaan.destroy');
            Route::post('pilih-leader', [PekerjaanController::class, 'pilihLeader'])->name('program-kerja.pekerjaan.pilih-leader');
            Route::post('validasi', [PekerjaanController::class, 'validasi'])->name('program-kerja.pekerjaan.validasi');
            Route::post('import-pekerjaan', [PekerjaanController::class, 'importPekerjaan'])->name('program-kerja.pekerjaan.import.store');
            Route::put('{id}/update-biaya', [PekerjaanController::class, 'updateBiaya'])->name('program-kerja.pekerjaan.update-biaya');
        });

        // KPI Program Kerja
        Route::group(['prefix' => 'kpi'], function () {
            Route::get('/', [KpiProkerController::class, 'index'])->name('program-kerja.kpi.index');
            Route::post('store', [KpiProkerController::class, 'store'])->name('program-kerja.kpi.store');
            Route::get('{id}/edit', [KpiProkerController::class, 'edit'])->name('program-kerja.kpi.edit');
            Route::put('{id}/update', [KpiProkerController::class, 'update'])->name('program-kerja.kpi.update');
            Route::delete('{id}/destroy', [KpiProkerController::class, 'destroy'])->name('program-kerja.kpi.destroy');
        });

        // Unit Kerja Program Kerja
        Route::group(['prefix' => 'unit-kerja'], function () {
            Route::get('/', [UnitKerjaProkerController::class, 'index'])->name('program-kerja.unit-kerja.index');
            Route::post('store', [UnitKerjaProkerController::class, 'store'])->name('program-kerja.unit-kerja.store');
            Route::get('{id}/edit', [UnitKerjaProkerController::class, 'edit'])->name('program-kerja.unit-kerja.edit');
            Route::put('{id}/update', [UnitKerjaProkerController::class, 'update'])->name('program-kerja.unit-kerja.update');
            Route::delete('{id}/destroy', [UnitKerjaProkerController::class, 'destroy'])->name('program-kerja.unit-kerja.destroy');
        });

        // Pengaturan Program Kerja
        Route::group(['prefix' => 'pengaturan'], function () {
            Route::get('/', [PengaturanController::class, 'index'])->name('program-kerja.pengaturan.index');
            Route::get('edit', [PengaturanController::class, 'edit'])->name('program-kerja.pengaturan.edit');
            Route::post('store', [PengaturanController::class, 'store'])->name('program-kerja.pengaturan.store');
        });

        // Users Program Kerja
        // Route::group(['prefix' => 'users'], function () {
        //     Route::get('/', [UsersController::class, 'index'])->name('program-kerja.users.index');

        //     Route::group(['prefix' => 'pilihan'], function () {
        //         Route::post('show', [UsersController::class, 'pilihanUsers'])->name('users-program-kerja.pilihan.show');
        //         Route::post('store', [UsersController::class, 'storeUsers'])->name('users-program-kerja.pilihan.store');
        //         Route::delete('{manajemen_id}/destroy', [UsersController::class, 'destroyUsers'])->name('users-program-kerja.pilihan.destroy');
        //     });
        // });

        // Anggota Pekerjaan
        Route::group(['prefix' => 'anggota-pekerjaan'], function () {
            Route::get('/', [AnggotaPekerjaanController::class, 'index'])->name('program-kerja.anggota.index');

            Route::get('{pekerjaanId}/show', [AnggotaPekerjaanController::class, 'show'])->name('program-kerja-pekerjaan.anggota.show');
            Route::post('{pekerjaanId}/store', [AnggotaPekerjaanController::class, 'store'])->name('program-kerja-pekerjaan.anggota.store');
            Route::delete('{pekerjaanId}/destroy', [AnggotaPekerjaanController::class, 'destroy'])->name('program-kerja-pekerjaan.anggota.destroy');
        });
    });
});
