@extends('layouts.app')

@section('title', 'Grup Permission')

@section('content')
    <x-page-header title="Grup Permission" subtitle="Kelompokkan hak akses permission berdasarkan modul aplikasi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openGrupModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Grup
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.user.rolePermissions.partials.tabs', ['activeTab' => 'grup-permission'])

    <x-datatable-card title="Daftar Grup Permission" tableId="table_grup_permission">
        <x-slot:thead>
            <tr>
                <th>Nama Grup Permission</th>
                <th class="w-[160px]">Jumlah Permission</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.user.rolePermissions.grupPermission.modals.form')
@endsection

@push('scripts')
    @include('contents.user.rolePermissions.grupPermission.js.datatable')
    @include('contents.user.rolePermissions.grupPermission.js.crud')
@endpush
