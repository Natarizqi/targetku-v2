@extends('layouts.app')

@section('title', 'Route Permission')

@section('content')
    <x-page-header title="Route Permission" subtitle="Daftar named route Laravel yang diproteksi oleh middleware hak akses">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openRoutePermModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Route
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.user.rolePermissions.partials.tabs', ['activeTab' => 'route-permission'])

    @if(count($unregisteredRoutes) > 0)
        <div class="mb-5 rounded-lg border border-border bg-card px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-foreground">
                <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">{{ count($unregisteredRoutes) }}</span>
                <span>Route berproteksi <code class="font-mono text-[11px] px-1 py-0.5 rounded bg-accent">checkpermission</code> belum terdaftar di database. Anda dapat langsung memilihnya saat klik <strong>Tambah Route</strong>.</span>
            </div>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="openRoutePermModal()">
                Daftarkan Sekarang
            </button>
        </div>
    @endif

    <x-datatable-card title="Daftar Route Permission" tableId="table_route_permission">
        <x-slot:thead>
            <tr>
                <th>Nama Route / URL</th>
                <th>Keterangan</th>
                <th class="w-[150px]">Digunakan Oleh</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.user.rolePermissions.routePermissions.modals.form')
@endsection

@push('scripts')
    @include('contents.user.rolePermissions.routePermissions.js.datatable')
    @include('contents.user.rolePermissions.routePermissions.js.crud')
@endpush
