@extends('layouts.app')

@section('title', 'Laporan KPI')

@section('content')
    <x-page-header title="Laporan Pencapaian KPI"
                   subtitle="Monitoring progres program kerja dan realisasi anggaran berdasarkan indikator KPI">
        <x-slot:actions>
            <a id="btn_export_kpi_excel"
               href="{{ route('program-kerja.laporan-by-kpi.export-excel') }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a id="btn_export_kpi_pdf"
               href="{{ route('program-kerja.laporan-by-kpi.export-pdf') }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('contents.programKerja.laporan.partials.tabs', ['activeTab' => 'kpi'])

    <x-datatable-card title="Rekapitulasi Laporan KPI" table-id="laporan-kpi-table">
        <x-slot:filters>
            <div class="flex flex-col gap-1 w-full sm:w-64">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_instansi">Instansi</label>
                <select id="filter_kpi_instansi" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Instansi</option>
                    @foreach($instansi as $ins)
                        <option value="{{ $ins->id }}">{{ $ins->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-40">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_tahun">Tahun</label>
                <select id="filter_kpi_tahun" class="kt-select kt-select-sm w-full tabular-nums">
                    <option value="">Semua Tahun</option>
                    @foreach($tahun as $t)
                        <option value="{{ $t }}" @selected($t == date('Y'))>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Area Kinerja Utama</th>
                <th>Nama KPI</th>
                <th>Progres Program Kerja</th>
                <th>Penggunaan Anggaran</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>
@endsection

@push('scripts')
    @include('contents.programKerja.laporan.js.laporanKpi')
@endpush
