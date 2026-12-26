@extends('layouts.app')

@section('title', 'Data KPI')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Data KPI" subtitle="Kelola target indikator kinerja utama, bobot, skor pencapaian, dan ekspor laporan">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportKpi('excel')">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </button>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportKpi('pdf')">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </button>
            <a href="{{ route('program-kerja.rencana-terpadu.index') }}" class="kt-btn kt-btn-outline kt-btn-sm border-primary/40 text-primary hover:bg-primary/5">
                <i class="ki-filled ki-abstract-26 text-sm"></i>
                Rencana Terpadu
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openKpiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah KPI
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.kpi.partials.tabs', ['activeTab' => 'data-kpi'])

    <div class="mb-6">
        @livewire('kpi.rangkuman-kpi')
    </div>

    <x-datatable-card title="Daftar Key Performance Indicator" tableId="table_data_kpi">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-[210px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_instansi">Instansi</label>
                    <select id="filter_kpi_instansi" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-[210px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_area">Area Kinerja Utama</label>
                <select id="filter_kpi_area" class="kt-select kt-select-sm">
                    <option value="">Semua Area Kinerja</option>
                    @foreach($areaKinerja as $ak)
                        <option value="{{ $ak->id }}">{{ $ak->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-[130px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_tahun">Tahun</label>
                <select id="filter_kpi_tahun" class="kt-select kt-select-sm">
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Nama KPI</th>
                <th>Target</th>
                <th>Bobot</th>
                <th>Skor</th>
                <th>Skor Akhir</th>
                <th>Tahun</th>
                <th>Instansi</th>
                <th>Detail</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.kpi.dataKpi.modals.form')
@endsection

@push('scripts')
    @include('contents.kpi.dataKpi.js.datatable')
    @include('contents.kpi.dataKpi.js.crud')
    @include('contents.kpi.dataKpi.js.export')
@endpush
