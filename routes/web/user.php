<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Web\User\UserController;
// use App\Http\Controllers\Web\User\LogUserController;
use App\Http\Controllers\Web\User\GantiPasswordController;
use App\Http\Controllers\Web\User\GantiProfilController;
use App\Http\Controllers\Web\User\RoutePermissionController;
use App\Http\Controllers\Web\User\PermissionController;
use App\Http\Controllers\Web\User\MenuController;
use App\Http\Controllers\Web\User\GrupPermissionController;
use App\Http\Controllers\Web\User\RoleController;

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

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'checkpermission'])->group(function () {
    // Route User
    Route::group(['prefix' => 'user'], function () {
        Route::get('/', [UserController::class, 'index'])->name('user.index');
        Route::post('store', [UserController::class, 'store'])->name('user.store');
        Route::get('{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('{id}/update', [UserController::class, 'update'])->name('user.update');
        Route::delete('{id}/destroy', [UserController::class, 'destroy'])->name('user.destroy');
        Route::put('{id}/ganti-password', [UserController::class, 'gantiPassword'])->name('user.ganti-password.update');
        Route::post('{id}/role', [UserController::class, 'storeRole'])->name('user.role.store');
    });

    // Ganti Password
    Route::group(['prefix' => 'ganti-password'], function () {
        Route::get('/', [GantiPasswordController::class, 'index'])->name('ganti-password.index');

        Route::post('/', [GantiPasswordController::class, 'gantiPassword'])->name('ganti-password.store');
    });

    // Ganti Profil
    // Route::group(['prefix' => 'ganti-profil'], function () {
    //     Route::get('/', [GantiProfilController::class, 'index'])->name('ganti-profil.index');

    //     Route::post('/', [GantiProfilController::class, 'gantiProfil'])->name('ganti-profil.store');

    //     Route::post('upload-foto', [GantiProfilController::class, 'uploadFoto'])->name('ganti-profil.foto.store');
    //     Route::delete('hapus-foto', [GantiProfilController::class, 'destroyFoto'])->name('ganti-profil.foto.destroy');

    //     Route::post('logo-diklat/upload', [GantiProfilController::class, 'uploadLogoDiklat'])->name('ganti-profil.logo-diklat.upload');
    //     Route::delete('logo-diklat/delete', [GantiProfilController::class, 'deleteLogoDiklat'])->name('ganti-profil.logo-diklat.delete');
    // });

    // Route Route Permission
    Route::group(['prefix' => 'route-permission'], function () {
        Route::get('/', [RoutePermissionController::class, 'index'])->name('route-permission.index');
        Route::post('store', [RoutePermissionController::class, 'store'])->name('route-permission.store');
        Route::get('{id}/edit', [RoutePermissionController::class, 'edit'])->name('route-permission.edit');
        Route::put('{id}/update', [RoutePermissionController::class, 'update'])->name('route-permission.update');
        Route::delete('{id}/destroy', [RoutePermissionController::class, 'destroy'])->name('route-permission.destroy');
    });

    // Route Permission
    Route::group(['prefix' => 'permission'], function () {
        Route::get('/', [PermissionController::class, 'index'])->name('permission.index');
        Route::post('store', [PermissionController::class, 'store'])->name('permission.store');
        Route::get('{id}/edit', [PermissionController::class, 'edit'])->name('permission.edit');
        Route::put('{id}/update', [PermissionController::class, 'update'])->name('permission.update');
        Route::delete('{id}/destroy', [PermissionController::class, 'destroy'])->name('permission.destroy');

        Route::post('{id}/route-permission/store', [PermissionController::class, 'storeRoutePermission'])->name('permission.route-permission.store');
        Route::delete('{id}/route-permission/{routePermission}/destroy', [PermissionController::class, 'destroyRoutePermission'])->name('permission.route-permission.destroy');
        Route::post('/list-route-permission', [PermissionController::class, 'listRoutePermission'])->name('permission.list-route-permission.show');
    });

    // Route menu
    Route::group(['prefix' => 'menu'], function () {
        Route::get('/', [MenuController::class, 'index'])->name('menu.index');
        Route::post('store', [MenuController::class, 'store'])->name('menu.store');
        Route::get('{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
        Route::put('{id}/update', [MenuController::class, 'update'])->name('menu.update');
        Route::delete('{id}/destroy', [MenuController::class, 'destroy'])->name('menu.destroy');
        Route::get('select-parent', [MenuController::class, 'showSelectParentMenu'])->name('menu.select-parent');
    });

    // Route Grup Permission
    Route::group(['prefix' => 'grup-permission'], function () {
        Route::get('/', [GrupPermissionController::class, 'index'])->name('grup-permission.index');
        Route::post('store', [GrupPermissionController::class, 'store'])->name('grup-permission.store');
        Route::get('{id}/edit', [GrupPermissionController::class, 'edit'])->name('grup-permission.edit');
        Route::put('{id}/update', [GrupPermissionController::class, 'update'])->name('grup-permission.update');
        Route::delete('{id}/destroy', [GrupPermissionController::class, 'destroy'])->name('grup-permission.destroy');
    });

    // Route Role
    Route::group(['prefix' => 'role'], function () {
        Route::get('/', [RoleController::class, 'index'])->name('role.index');
        Route::post('store', [RoleController::class, 'store'])->name('role.store');
        Route::get('{id}/edit', [RoleController::class, 'edit'])->name('role.edit');
        Route::put('{id}/update', [RoleController::class, 'update'])->name('role.update');
        Route::delete('{id}/destroy', [RoleController::class, 'destroy'])->name('role.destroy');

        Route::post('{id}/permission/store', [RoleController::class, 'storeRolePermission'])->name('role.permission.store');
        Route::get('{id}/list-permission', [RoleController::class, 'listPermission'])->name('role.list-permission.show');
    });

    //Route Log
    // Route::group(['prefix' => 'log-user'], function () {
    //     Route::get('/', [LogUserController::class, 'index'])->name('log-user.index');
    // });
});
