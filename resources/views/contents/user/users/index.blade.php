@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
    <x-page-header title="Manajemen User" subtitle="Kelola akun pengguna sistem, status aktif, password, dan role akses">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openUserModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah User
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar User" tableId="table_users">
        <x-slot:filters>
            <div class="w-full sm:w-[200px]">
                <select id="filter_user_role" class="kt-select kt-select-sm">
                    <option value="">Semua Role</option>
                    @foreach($role as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-[160px]">
                <select id="filter_user_status" class="kt-select kt-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="tidak">Tidak Aktif</option>
                </select>
            </div>
        </x-slot:filters>
        <x-slot:thead>
            <tr>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Status</th>
                <th>Role</th>
                <th class="w-[140px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.user.users.modals.form')
    @include('contents.user.users.modals.password')
    @include('contents.user.users.modals.role')
@endsection

@push('scripts')
    @include('contents.user.users.js.datatable')
    @include('contents.user.users.js.crud')
    @include('contents.user.users.js.password')
    @include('contents.user.users.js.role')
@endpush
