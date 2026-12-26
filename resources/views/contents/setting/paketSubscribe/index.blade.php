@extends('layouts.app')

@section('title', 'Paket Subscribe')

@section('content')
    <x-page-header title="Paket Subscribe"
                   subtitle="Kelola paket langganan instansi dan pantau riwayat aktivasi maupun perpanjangan masa aktif">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPaketModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Paket
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="flex flex-col gap-6">
        <x-datatable-card title="Daftar Paket Subscribe Instansi" subtitle="Paket langganan otomatis berlaku bagi seluruh SDM di bawah instansi terkait" table-id="paket-subscribe-table">
            <x-slot:thead>
                <tr>
                    <th>Nama Paket</th>
                    <th>Durasi Masa Aktif</th>
                    <th>Instansi Pengguna</th>
                    <th class="w-[100px] text-right">Aksi</th>
                </tr>
            </x-slot:thead>
        </x-datatable-card>

        <x-datatable-card title="Riwayat Aktivasi & Perpanjangan Subscribe" subtitle="Log lengkap seluruh aktivasi awal dan perpanjangan langganan lintas instansi" table-id="riwayat-subscribe-table">
            <x-slot:filters>
                <div class="flex flex-col gap-1 w-full sm:w-64">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_riwayat_instansi">Instansi</label>
                    <select id="filter_riwayat_instansi" class="kt-select kt-select-sm w-full">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $ins)
                            <option value="{{ $ins->id }}">{{ $ins->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1 w-full sm:w-48">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_riwayat_mode">Jenis Transaksi</label>
                    <select id="filter_riwayat_mode" class="kt-select kt-select-sm w-full">
                        <option value="">Semua Jenis</option>
                        <option value="aktivasi">Aktivasi Awal</option>
                        <option value="extend">Perpanjangan</option>
                        <option value="reset">Mulai Baru</option>
                    </select>
                </div>
            </x-slot:filters>

            <x-slot:thead>
                <tr>
                    <th>Waktu</th>
                    <th>Instansi</th>
                    <th>Paket &amp; Durasi</th>
                    <th>Perubahan Masa Aktif</th>
                    <th>Jenis</th>
                    <th>Admin &amp; Catatan</th>
                </tr>
            </x-slot:thead>
        </x-datatable-card>
    </div>

    @include('contents.setting.paketSubscribe.modals.form')
@endsection

@push('scripts')
    @include('contents.setting.paketSubscribe.js.datatable')
    @include('contents.setting.paketSubscribe.js.crud')
@endpush
