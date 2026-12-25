@extends('layouts.app')

@section('title', 'Manajemen Role')

@section('content')
    <x-page-header title="Manajemen Role" subtitle="Kelola role pengguna, kebijakan akses lintas user, dan daftar permission per role">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openRoleModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Role
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.user.rolePermissions.partials.tabs', ['activeTab' => 'role'])

    <x-datatable-card title="Daftar Role" tableId="table_role">
        <x-slot:thead>
            <tr>
                <th>Nama Role</th>
                <th>Ubah Data User Lain</th>
                <th>Lihat Data User Lain</th>
                <th>Permission</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.user.rolePermissions.roles.modals.form')
    @include('contents.user.rolePermissions.roles.modals.permission')
@endsection

@push('scripts')
    @include('contents.user.rolePermissions.roles.js.datatable')
    @include('contents.user.rolePermissions.roles.js.crud')
    @include('contents.user.rolePermissions.roles.js.permission')
@endpush
