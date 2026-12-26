@extends('layouts.app')

@section('title', 'KPI Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <x-datatable-card title="KPI Terhubung ke Program Kerja" tableId="table_kpi_proker_tab">
        <x-slot:toolbar>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="openAttachExistingKpiModal()">
                <i class="ki-filled ki-abstract-26 text-sm"></i>
                Hubungkan KPI Eksisting
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openKpiProkerModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Buat KPI Baru
            </button>
        </x-slot:toolbar>

        <x-slot:thead>
            <tr>
                <th>Nama KPI</th>
                <th>Target</th>
                <th>Bobot</th>
                <th>Skor</th>
                <th>Skor Akhir</th>
                <th>Pekerjaan</th>
                <th>Detail</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.programKerja.kpi.modals.form')
    @include('contents.programKerja.kpi.modals.attachExisting')
@endsection

@push('scripts')
    @include('contents.programKerja.kpi.js.datatable')
    @include('contents.programKerja.kpi.js.crud')
    @include('contents.programKerja.kpi.js.attachExisting')
@endpush
