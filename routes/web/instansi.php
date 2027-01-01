<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\Instansi\DataInstansiController;
use App\Http\Controllers\Web\Instansi\DataKaryawanController;
use App\Http\Controllers\Web\Instansi\DataManajemenController;
use App\Http\Controllers\Web\Instansi\SettingProfilController;
use App\Http\Controllers\Web\Instansi\RegistrasiController;
use App\Http\Controllers\Web\Instansi\ForumController;
use App\Http\Controllers\Web\Instansi\ForumInteraksiController;
use App\Http\Controllers\Web\Instansi\EDokumenController;
use App\Http\Controllers\Web\Instansi\MasterJabatanPegawaiController;
use App\Http\Controllers\Web\Instansi\MasterUnitKerjaController;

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

Route::group(['prefix' => 'registrasi', 'middleware' => ['guest']], function () {
    Route::get('form', [RegistrasiController::class, 'index'])
        ->middleware('throttle:30,1')
        ->name('registrasi.form');
    Route::get('captcha', [RegistrasiController::class, 'captcha'])
        ->middleware('throttle:30,1')
        ->name('registrasi.captcha');
    Route::post('store', [RegistrasiController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('registrasi.store');
    Route::post('upload', [RegistrasiController::class, 'upload'])
        ->middleware('throttle:10,1')
        ->name('registrasi.upload');
    Route::delete('delete', [RegistrasiController::class, 'delete'])
        ->middleware('throttle:20,1')
        ->name('registrasi.delete');
    Route::get('verifikasi', [RegistrasiController::class, 'verifikasi'])
        ->middleware('throttle:30,1')
        ->name('registrasi.verifikasi');
});

Route::group(['middleware' => ['auth', 'checkpermission', 'checkuserexpired']], function () {

    // Data Instansi
    Route::group(['prefix' => 'data-instansi'], function () {
        Route::get('/', [DataInstansiController::class, 'index'])->name('data-instansi.index');
        Route::post('store', [DataInstansiController::class, 'store'])->name('data-instansi.store');
        Route::get('{id}/edit', [DataInstansiController::class, 'edit'])->name('data-instansi.edit');
        Route::get('{id}/preview', [DataInstansiController::class, 'preview'])->name('data-instansi.preview');
        Route::put('{id}/update', [DataInstansiController::class, 'update'])->name('data-instansi.update');
        Route::delete('{id}/destroy', [DataInstansiController::class, 'destroy'])->name('data-instansi.destroy');

        Route::get('{id}/unduh-surat', [DataInstansiController::class, 'unduhSuratPernyataan'])->name('data-instansi.unduh-surat');
        Route::get('{id}/riwayat-subscribe', [DataInstansiController::class, 'riwayatSubscribe'])->name('data-instansi.riwayat-subscribe');
        Route::get('{id}/edit/akun-user', [DataInstansiController::class, 'editAkunUser'])->name('data-instansi.edit-akun-user');
        Route::put('{id}/update/akun-user', [DataInstansiController::class, 'updateAkunUser'])->name('data-instansi.update-akun-user');
    });

    // Data SDM
    Route::group(['prefix' => 'data-manajemen'], function () {
        Route::get('/', [DataManajemenController::class, 'index'])->name('data-manajemen.index');
        Route::post('store', [DataManajemenController::class, 'store'])->name('data-manajemen.store');
        Route::get('{id}/edit', [DataManajemenController::class, 'edit'])->name('data-manajemen.edit');
        Route::get('{id}/preview', [DataManajemenController::class, 'preview'])->name('data-manajemen.preview');
        Route::put('{id}/update', [DataManajemenController::class, 'update'])->name('data-manajemen.update');
        Route::delete('{id}/destroy', [DataManajemenController::class, 'destroy'])->name('data-manajemen.destroy');

        Route::get('{id}/edit/akun-user', [DataManajemenController::class, 'editAkunUser'])->name('data-manajemen.edit-akun-user');
        Route::put('{id}/update/akun-user', [DataManajemenController::class, 'updateAkunUser'])->name('data-manajemen.update-akun-user');
        Route::post('reset', [DataManajemenController::class, 'resetAkun'])->name('data-manajemen.reset');
        Route::post('import', [DataManajemenController::class, 'import'])->name('data-manajemen.import');
    });

    // Data Karyawan / Anggota Pelaksana
    Route::group(['prefix' => 'data-karyawan'], function () {
        Route::get('/', [DataKaryawanController::class, 'index'])->name('data-karyawan.index');
        Route::post('store', [DataKaryawanController::class, 'store'])->name('data-karyawan.store');
        Route::get('{id}/edit', [DataKaryawanController::class, 'edit'])->name('data-karyawan.edit');
        Route::put('{id}/update', [DataKaryawanController::class, 'update'])->name('data-karyawan.update');
        Route::delete('{id}/destroy', [DataKaryawanController::class, 'destroy'])->name('data-karyawan.destroy');
    });

    // Setting Profil Instansi dan SDM
    Route::group(['prefix' => 'setting-profil'], function () {
        Route::get('/', [SettingProfilController::class, 'index'])->name('setting-profil.index');
        Route::post('update', [SettingProfilController::class, 'update'])->name('setting-profil.update');

        Route::post('upload', [SettingProfilController::class, 'upload'])->name('setting-profil.upload');
        Route::delete('delete', [SettingProfilController::class, 'delete'])->name('setting-profil.delete');
    });

    // Route Forum Instansi
    Route::group(['prefix' => 'forum'], function () {
        Route::get('/', [ForumController::class, 'index'])->name('forum.index');
        Route::get('{id}/show', [ForumController::class, 'show'])->name('forum.show');
        Route::post('store', [ForumController::class, 'store'])->name('forum.store');
        Route::get('{id}/edit', [ForumController::class, 'edit'])->name('forum.edit');
        Route::put('{id}/update', [ForumController::class, 'update'])->name('forum.update');
        Route::delete('{id}/destroy', [ForumController::class, 'destroy'])->name('forum.destroy');

        Route::get('semua-bahasan', [ForumController::class, 'semuaBahasan'])->name('forum.semua-bahasan');
    });

    // Route Komentar Forum
    Route::group(['prefix' => 'forum-interaksi'], function () {
        Route::get('{id}/join-forum', [ForumInteraksiController::class, 'joinForum'])->name('forum-interaksi.join-forum');
        Route::post('send-komentar', [ForumInteraksiController::class, 'sendKomentar'])->name('forum-interaksi.send-komentar');
        Route::get('{id}/edit', [ForumInteraksiController::class, 'edit'])->name('forum-interaksi.komentar.edit');
        Route::put('{id}/update', [ForumInteraksiController::class, 'update'])->name('forum-interaksi.komentar.update');
        Route::delete('{id}/destroy', [ForumInteraksiController::class, 'destroy'])->name('forum-interaksi.komentar.destroy');
    });

    // Route Kategori Materi
    Route::group(['prefix' => 'e-dokumen'], function () {
        Route::get('/', [EDokumenController::class, 'index'])->name('e-dokumen.index');
        Route::post('store', [EDokumenController::class, 'store'])->name('e-dokumen.store');
        Route::get('{id}/edit', [EDokumenController::class, 'edit'])->name('e-dokumen.edit');
        Route::put('{id}/update', [EDokumenController::class, 'update'])->name('e-dokumen.update');
        Route::delete('{id}/destroy', [EDokumenController::class, 'destroy'])->name('e-dokumen.destroy');

        Route::post('lampiran-file', [EDokumenController::class, 'uploadLampiranFile'])->name('e-dokumen.lampiran-file.store');
        Route::delete('lampiran-file', [EDokumenController::class, 'hapusLampiranFile'])->name('e-dokumen.lampiran-file.destroy');
        Route::get('{filename}/lampiran-file/show', [EDokumenController::class, 'showLampiranMain'])->name('e-dokumen.lampian-file-main.show');
        Route::delete('{filename}/lampiran-file', [EDokumenController::class, 'hapusLampiranFileMain'])->name('e-dokumen.lampiran-file-main.destroy');
    });

    // Master Jabatan Pegawai
    Route::group(['prefix' => 'master-jabatan-pegawai'], function () {
        Route::get('/', [MasterJabatanPegawaiController::class, 'index'])->name('data-pegawai.jabatan.index');
        Route::post('store', [MasterJabatanPegawaiController::class, 'store'])->name('data-pegawai.jabatan.store');
        Route::get('{id}/edit', [MasterJabatanPegawaiController::class, 'edit'])->name('data-pegawai.jabatan.edit');
        Route::put('{id}/update', [MasterJabatanPegawaiController::class, 'update'])->name('data-pegawai.jabatan.update');
        Route::delete('{id}/destroy', [MasterJabatanPegawaiController::class, 'destroy'])->name('data-pegawai.jabatan.destroy');
        Route::post('list-jabatan', [MasterJabatanPegawaiController::class, 'listJabatan'])->name('data-pegawai.jabatan-list.show');
    });

    // Master Unit Kerja
    Route::group(['prefix' => 'master-unit-kerja'], function () {
        Route::get('/', [MasterUnitKerjaController::class, 'index'])->name('data-pegawai.unit-kerja.index');
        Route::post('store', [MasterUnitKerjaController::class, 'store'])->name('data-pegawai.unit-kerja.store');
        Route::get('{id}/edit', [MasterUnitKerjaController::class, 'edit'])->name('data-pegawai.unit-kerja.edit');
        Route::put('{id}/update', [MasterUnitKerjaController::class, 'update'])->name('data-pegawai.unit-kerja.update');
        Route::delete('{id}/destroy', [MasterUnitKerjaController::class, 'destroy'])->name('data-pegawai.unit-kerja.destroy');
        Route::post('list-unit-kerja', [MasterUnitKerjaController::class, 'listUnitKerja'])->name('data-pegawai.unit-kerja-list.show');
    });
});
