@extends('layouts.app')

@section('title', 'Master Nama KPI')

@section('content')
    <x-page-header :title="'Master Nama KPI — ' . $areaKinerjaUtama->nama" subtitle="Daftar nama indikator kinerja di bawah area kinerja utama terpilih">
        <x-slot:actions>
            <a href="{{ route('area-kinerja-utama.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-left text-xs"></i>
                Kembali
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openNamaKpiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Nama KPI
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Nama KPI" tableId="table_nama_kpi">
        <x-slot:thead>
            <tr>
                <th>Nama KPI</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.kpi.master.namaKpi.modals.form')
@endsection

@push('scripts')
    @include('contents.kpi.master.namaKpi.js.datatable')
    @include('contents.kpi.master.namaKpi.js.crud')
@endpush
