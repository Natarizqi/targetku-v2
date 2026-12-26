@extends('layouts.app')

@section('title', 'Detail KPI')

@section('content')
    @if($kpi)
        @php
            $judulKpi = $kpi->namaKpi ? $kpi->namaKpi->nama : $kpi->nama;
            $areaLabel = $kpi->areaKinerjaUtama?->nama;
            $subtitleParts = array_filter([
                $areaLabel ? 'Area: ' . $areaLabel : null,
                'Tahun ' . $kpi->tahun,
                'Target ' . ($kpi->pembanding_kpi ?? '') . ' ' . $kpi->target . ' ' . ($kpi->pengukuran_kpi ?? ''),
                'Bobot ' . $kpi->bobot . '%',
            ]);
        @endphp

        <x-page-header :title="$judulKpi" :subtitle="implode(' · ', $subtitleParts)">
            <x-slot:actions>
                <a href="{{ route('data-kpi.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-left text-xs"></i>
                    Kembali
                </a>
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="openHasilKpiModal()">
                    <i class="ki-filled ki-notepad-edit text-sm"></i>
                    Input Realisasi &amp; Skor
                </button>
                <a href="{{ route('program-kerja.rencana-terpadu.index', ['kpi_id' => $kpi->id]) }}" class="kt-btn kt-btn-outline kt-btn-sm border-primary/40 text-primary hover:bg-primary/5">
                    <i class="ki-filled ki-abstract-26 text-sm"></i>
                    Rencana Terpadu
                </a>
                <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openAddProkerKpiModal()">
                    <i class="ki-filled ki-plus text-sm"></i>
                    Hubungkan Program Kerja
                </button>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
            <div class="lg:col-span-5">
                @livewire('kpi.hasil-kpi', ['kpiId' => $kpi->id])
            </div>
            <div class="lg:col-span-7">
                @livewire('kpi.detail-program-kerja', ['kpiId' => $kpi->id])
            </div>
        </div>

        <x-datatable-card title="Program Kerja Terkait KPI" tableId="table_kpi_proker">
            <x-slot:thead>
                <tr>
                    <th>Nama Program Kerja</th>
                    <th>Leader</th>
                    <th class="w-[80px]">Aksi</th>
                </tr>
            </x-slot:thead>
        </x-datatable-card>

        @include('contents.kpi.detailKpi.modals.hasil')
        @include('contents.kpi.detailKpi.modals.programKerja')
    @else
        <x-empty-state title="Data KPI tidak ditemukan" />
    @endif
@endsection

@if($kpi)
@push('scripts')
    @include('contents.kpi.detailKpi.js.datatable')
    @include('contents.kpi.detailKpi.js.hasil')
    @include('contents.kpi.detailKpi.js.programKerja')
@endpush
@endif
