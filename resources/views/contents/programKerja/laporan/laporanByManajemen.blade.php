@extends('layouts.app')

@section('title', 'Laporan Monev Aktifitas')

@section('content')
    <x-page-header title="Laporan Monev Aktifitas"
                   subtitle="Ringkasan capaian program kerja dan pekerjaan per personel manajemen">
        <x-slot:actions>
            <a href="{{ route('program-kerja.laporan-by-manajemen.export-excel', ['tanggal' => $tanggal]) }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a href="{{ route('program-kerja.laporan-by-manajemen.export-pdf', ['tanggal' => $tanggal]) }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Filter Periode --}}
    <div class="kt-card p-4 mb-5">
        <form method="GET" action="{{ route('program-kerja.laporan-by-manajemen.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div class="flex-1 max-w-sm">
                <label class="kt-form-label" for="filter_tanggal_monev">Periode Tanggal (dd/mm/yyyy - dd/mm/yyyy)</label>
                <input type="text"
                       id="filter_tanggal_monev"
                       name="tanggal"
                       value="{{ $tanggal }}"
                       class="kt-input w-full tabular-nums"
                       placeholder="01/01/2026 - 31/12/2026" />
            </div>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">
                <i class="ki-filled ki-filter text-sm"></i>
                Terapkan Periode
            </button>
        </form>
    </div>

    {{-- Ringkasan Sorotan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <x-stat-card label="Proker Terbanyak"
                     :value="($prokerTerbanyak->totalLeaderProgramKerja ?? 0) . ' Proker'"
                     :meta="$prokerTerbanyak->nama_lengkap ?? 'Belum ada data'" />
        <x-stat-card label="Proker Terlambat Tertinggi"
                     :value="($prokerTerlambatTerbanyak->programKerjaTerlambat ?? 0) . ' Proker'"
                     :meta="$prokerTerlambatTerbanyak->nama_lengkap ?? 'Belum ada data'" />
        <x-stat-card label="Pekerjaan Terbanyak"
                     :value="($pekerjaanTerbanyak->totalPekerjaan ?? 0) . ' Tugas'"
                     :meta="$pekerjaanTerbanyak->nama_lengkap ?? 'Belum ada data'"
                     accent />
        <x-stat-card label="Pekerjaan Terlambat Tertinggi"
                     :value="($pekerjaanTerlambatTerbanyak->totalPekerjaanTerlambat ?? 0) . ' Tugas'"
                     :meta="$pekerjaanTerlambatTerbanyak->nama_lengkap ?? 'Belum ada data'" />
    </div>

    {{-- Daftar Detail Per Manajemen --}}
    <x-card title="Rincian Capaian Per Manajemen" subtitle="Periode {{ $tanggal }}">
        @livewire('program-kerja.laporan-by-manajemen', ['filterTanggal' => $tanggal])
    </x-card>
@endsection
