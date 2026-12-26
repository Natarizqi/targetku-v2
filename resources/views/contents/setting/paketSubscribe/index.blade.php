@extends('layouts.app')

@section('title', 'Paket Subscribe')

@section('content')
    <x-page-header title="Paket Subscribe"
                   subtitle="Kelola paket langganan instansi yang otomatis berlaku bagi seluruh SDM di bawah instansi terkait">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPaketModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Paket
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Paket Subscribe Instansi" table-id="paket-subscribe-table">
        <x-slot:thead>
            <tr>
                <th>Nama Paket</th>
                <th>Durasi Masa Aktif</th>
                <th>Instansi Pengguna</th>
                <th class="w-[100px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.setting.paketSubscribe.modals.form')
@endsection

@push('scripts')
    @include('contents.setting.paketSubscribe.js.datatable')
    @include('contents.setting.paketSubscribe.js.crud')
@endpush
