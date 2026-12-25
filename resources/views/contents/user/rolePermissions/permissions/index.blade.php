@extends('layouts.app')

@section('title', 'Permission')

@section('content')
    <x-page-header title="Manajemen Permission" subtitle="Kelola izin akses dan pemetaan route untuk setiap permission">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPermissionModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Permission
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.user.rolePermissions.partials.tabs', ['activeTab' => 'permission'])

    <x-datatable-card title="Daftar Permission" tableId="table_permission">
        <x-slot:filters>
            <div class="w-full sm:w-[240px]">
                <select id="filter_grup_permission" class="kt-select kt-select-sm">
                    <option value="">Semua Grup Permission</option>
                    @foreach($grupPermission as $grup)
                        <option value="{{ $grup->id }}">{{ $grup->name }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>
        <x-slot:thead>
            <tr>
                <th>Nama Permission</th>
                <th>Grup Permission</th>
                <th>Route Terkait</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.user.rolePermissions.permissions.modals.form')
    @include('contents.user.rolePermissions.permissions.modals.routes')
@endsection

@push('scripts')
    @include('contents.user.rolePermissions.permissions.js.datatable')
    @include('contents.user.rolePermissions.permissions.js.crud')
    @include('contents.user.rolePermissions.permissions.js.routes')
@endpush
