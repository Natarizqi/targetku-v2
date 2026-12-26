@extends('layouts.app')

@section('title', 'Unit Kerja Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <x-datatable-card title="Unit Kerja Terlibat" tableId="table_unit_kerja_proker">
        <x-slot:toolbar>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openUnitKerjaProkerModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Unit Kerja
            </button>
        </x-slot:toolbar>

        <x-slot:thead>
            <tr>
                <th>Nama Unit Kerja</th>
                <th class="w-[80px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.programKerja.unitKerja.modals.form')
@endsection

@push('scripts')
    @include('contents.programKerja.unitKerja.js.datatable')
    @include('contents.programKerja.unitKerja.js.crud')
@endpush
