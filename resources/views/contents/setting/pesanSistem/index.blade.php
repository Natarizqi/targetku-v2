@extends('layouts.app')

@section('title', 'Pesan Sistem')

@section('content')
    <x-page-header title="Pesan Sistem"
                   subtitle="Kelola teks pengumuman singkat dan pemberitahuan akun nonaktif">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPesanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Pesan
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.setting.partials.systemTabs', ['activeTab' => 'pesan'])

    <x-datatable-card title="Daftar Pesan Sistem" table-id="pesan-sistem-table">
        <x-slot:thead>
            <tr>
                <th>Jenis Pesan</th>
                <th>Isi Pesan</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.setting.pesanSistem.modals.form')
@endsection

@push('scripts')
    @include('contents.setting.pesanSistem.js.datatable')
    @include('contents.setting.pesanSistem.js.crud')
@endpush
