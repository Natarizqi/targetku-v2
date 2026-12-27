@extends('layouts.app')

@section('title', 'Data Instansi')

@section('content')
    @php
        $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
    @endphp
    <x-page-header title="Data Instansi" subtitle="Kelola instansi terdaftar, verifikasi registrasi baru, paket subscribe terpusat, dan akun administrator">
        @if($isSuperAdmin)
            <x-slot:actions>
                <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openInstansiModal()">
                    <i class="ki-filled ki-plus text-sm"></i>
                    Tambah Instansi
                </button>
            </x-slot:actions>
        @endif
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
            :meta="($summary['segeraHabis'] ?? 0) > 0 ? ($summary['segeraHabis'] . ' berakhir dalam 30 hari') : 'Berlaku untuk seluruh SDM instansi'" />

        <x-stat-card
            label="Menunggu Verifikasi"
            :value="number_format($summary['menungguVerifikasi'] ?? 0, 0, ',', '.')"
            :meta="($summary['totalSdm'] ?? 0) . ' total SDM terdaftar'" />
    </div>

    @if($isSuperAdmin && ($summary['menungguVerifikasi'] ?? 0) > 0)
        <div class="mb-5 rounded-xl border border-amber-300/70 dark:border-amber-500/30 bg-amber-50/70 dark:bg-amber-500/10 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-xs sm:text-sm text-foreground">
                <i class="ki-filled ki-information-2 text-amber-600 dark:text-amber-400 text-base shrink-0"></i>
                <span>
                    Ada <strong class="font-semibold">{{ $summary['menungguVerifikasi'] }} pengajuan registrasi instansi</strong> menunggu verifikasi dan aktivasi paket subscribe.
                </span>
            </div>
            <button type="button"
                    onclick="filterMenungguVerifikasi()"
                    class="kt-btn kt-btn-outline kt-btn-xs bg-card">
                Tampilkan Menunggu
            </button>
        </div>
    @endif

    <x-datatable-card title="Daftar Instansi" subtitle="Langganan (Subscribe) instansi otomatis berlaku untuk seluruh SDM di bawah instansi terkait" tableId="table_instansi">
        <x-slot:filters>
            <div class="flex flex-col gap-1 w-full sm:w-44">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_instansi">Status Aktif</label>
                <select id="filter_status_instansi" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Status</option>
                    <option value="Y">Aktif</option>
                    <option value="N">Tidak Aktif</option>
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-48">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_reg_instansi">Status Registrasi</label>
                <select id="filter_status_reg_instansi" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Registrasi</option>
                    <option value="Menunggu">Menunggu Verifikasi</option>
                    <option value="Setuju">Disetujui</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Instansi</th>
                <th>Kontak</th>
                <th>Status &amp; SDM</th>
                <th>Subscribe</th>
                <th class="w-[175px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.dataInstansi.modals.form')
    @include('contents.instansi.dataInstansi.modals.preview')
    @include('contents.instansi.dataInstansi.modals.verifikasi')
    @include('contents.instansi.dataInstansi.modals.subscribe')
    @include('contents.instansi.dataInstansi.modals.akun')
@endsection

@push('scripts')
    @include('contents.instansi.dataInstansi.js.datatable')
    @include('contents.instansi.dataInstansi.js.crud')
    @include('contents.instansi.dataInstansi.js.preview')
    @include('contents.instansi.dataInstansi.js.verifikasi')
    @include('contents.instansi.dataInstansi.js.subscribe')
    @include('contents.instansi.dataInstansi.js.akun')
@endpush
