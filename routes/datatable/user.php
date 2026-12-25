<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Datatables\User\UserDatatable;
use App\Http\Controllers\Datatables\User\LogUserDatatable;
use App\Http\Controllers\Datatables\User\RoutePermissionDatatable;
use App\Http\Controllers\Datatables\User\PermissionDatatable;
use App\Http\Controllers\Datatables\User\RoleDatatable;
use App\Http\Controllers\Datatables\User\MenuDatatable;
use App\Http\Controllers\Datatables\User\GrupPermissionDatatable;
use App\Http\Controllers\Datatables\User\ListRoutePermissionDatatable;

Route::middleware(['auth', 'checkpermission'])->group(function () {
    // User
    Route::post('user-datatable', UserDatatable::class)->name('user.datatable');
    Route::post('route-permission-datatable', RoutePermissionDatatable::class)->name('route-permission.datatable');
    Route::post('permission-datatable', PermissionDatatable::class)->name('permission.datatable');
    Route::post('role-datatable', RoleDatatable::class)->name('role.datatable');
    Route::post('menu-datatable', MenuDatatable::class)->name('menu.datatable');
    Route::post('grup-permission-datatable', GrupPermissionDatatable::class)->name('grup-permission.datatable');
    Route::post('permission-datatable/{id}/list-route-permission', ListRoutePermissionDatatable::class)->name('permission.list-route-permission.datatable');
});
