@extends('layouts.app')

@section('title', 'Laporan Monev Aktifitas')

@section('content')
    @php
        $prokerMaxCount = (int) ($prokerTerbanyak->totalLeaderProgramKerja ?? 0);
        $prokerLateCount = (int) ($prokerTerlambatTerbanyak->programKerjaTerlambat ?? 0);
        $tugasMaxCount = (int) ($pekerjaanTerbanyak->totalPekerjaan ?? 0);
        $tugasLateCount = (int) ($pekerjaanTerlambatTerbanyak->totalPekerjaanTerlambat ?? 0);
    @endphp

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

    @include('contents.programKerja.laporan.partials.date-range-filter', [
        'action' => route('program-kerja.laporan-by-manajemen.index'),
        'tanggal' => $tanggal,
        'startDate' => $startDate,
        'endDate' => $endDate,
    ])

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <x-stat-card label="Proker Terbanyak"
                     :value="$prokerMaxCount . ' Proker'"
                     :meta="$prokerMaxCount > 0 ? ($prokerTerbanyak->nama_lengkap ?? '-') : 'Belum ada data'" />
        <x-stat-card label="Proker Terlambat"
                     :value="$prokerLateCount . ' Proker'"
                     :meta="$prokerLateCount > 0 ? ($prokerTerlambatTerbanyak->nama_lengkap ?? '-') : 'Tidak ada keterlambatan'" />
        <x-stat-card label="Pekerjaan Terbanyak"
                     :value="$tugasMaxCount . ' Tugas'"
                     :meta="$tugasMaxCount > 0 ? ($pekerjaanTerbanyak->nama_lengkap ?? '-') : 'Belum ada data'"
                     accent />
        <x-stat-card label="Pekerjaan Terlambat"
                     :value="$tugasLateCount . ' Tugas'"
                     :meta="$tugasLateCount > 0 ? ($pekerjaanTerlambatTerbanyak->nama_lengkap ?? '-') : 'Tidak ada keterlambatan'" />
    </div>

    <x-card title="Rincian Capaian Per Manajemen" subtitle="Periode {{ $tanggal }}">
        @livewire('program-kerja.laporan-by-manajemen', ['filterTanggal' => $tanggal])
    </x-card>
@endsection

@push('scripts')
    @include('contents.programKerja.laporan.js.dateFilter')
@endpush
