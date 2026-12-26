@extends('layouts.app')

@section('title', 'Data Instansi')

@section('content')
    <x-page-header title="Data Instansi" subtitle="Kelola instansi terdaftar, status aktif, paket subscribe, dan akun administrator instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openInstansiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Instansi
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <x-stat-card
            label="Total Instansi"
            :value="number_format($summary['total'] ?? 0, 0, ',', '.')"
            :meta="($summary['nonaktif'] ?? 0) . ' tidak aktif'" />

        <x-stat-card
            label="Instansi Aktif"
            :value="number_format($summary['aktif'] ?? 0, 0, ',', '.')"
            :meta="($summary['total'] ?? 0) > 0 ? round((($summary['aktif'] ?? 0) / $summary['total']) * 100) . '% dari total terdaftar' : 'Belum ada data'"
            :accent="true" />

        <x-stat-card
            label="Subscribe Aktif"
            :value="number_format($summary['subscribeAktif'] ?? 0, 0, ',', '.')"
            :meta="($summary['segeraHabis'] ?? 0) > 0 ? ($summary['segeraHabis'] . ' berakhir dalam 30 hari') : 'Semua masa aktif aman'" />

        <x-stat-card
            label="Total SDM Terdaftar"
            :value="number_format($summary['totalSdm'] ?? 0, 0, ',', '.')"
            meta="Akumulasi personel lintas instansi" />
    </div>

    <x-datatable-card title="Daftar Instansi" subtitle="Klik jumlah SDM untuk langsung melihat personel pada instansi terkait" tableId="table_instansi">
        <x-slot:filters>
            <div class="flex flex-col gap-1 w-full sm:w-48">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_instansi">Status</label>
                <select id="filter_status_instansi" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Status</option>
                    <option value="Y">Aktif</option>
                    <option value="N">Tidak Aktif</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Instansi</th>
                <th>Kontak</th>
                <th>Status &amp; SDM</th>
                <th>Subscribe</th>
                <th class="w-[150px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.dataInstansi.modals.form')
    @include('contents.instansi.dataInstansi.modals.subscribe')
    @include('contents.instansi.dataInstansi.modals.akun')
@endsection

@push('scripts')
    @include('contents.instansi.dataInstansi.js.datatable')
    @include('contents.instansi.dataInstansi.js.crud')
    @include('contents.instansi.dataInstansi.js.subscribe')
    @include('contents.instansi.dataInstansi.js.akun')
@endpush
