@extends('layouts.app')

@section('title', 'Pekerjaan Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <x-datatable-card title="Daftar Pekerjaan" tableId="table_pekerjaan">
        <x-slot:toolbar>
            <a href="{{ route('program-kerja.pekerjaan.export-excel', $programKerja->id) }}" target="_blank" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a href="{{ route('program-kerja.pekerjaan.export-pdf', $programKerja->id) }}" target="_blank" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="App.openModal('modal_import_pekerjaan')">
                <i class="ki-filled ki-file-up text-sm"></i>
                Impor
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPekerjaanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Pekerjaan
            </button>
        </x-slot:toolbar>

        <x-slot:filters>
            <div class="flex flex-col gap-1 w-full sm:w-[180px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_pekerjaan_status">Status Pekerjaan</label>
                <select id="filter_pekerjaan_status" class="kt-select kt-select-sm">
                    <option value="">Semua Status</option>
                    <option value="list">Daftar Tunggu</option>
                    <option value="open">Bisa Dimulai</option>
                    <option value="on progress">Sedang Dikerjakan</option>
                    <option value="done">Selesai</option>
                    <option value="hold">Ditunda</option>
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-[180px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_pekerjaan_prioritas">Prioritas</label>
                <select id="filter_pekerjaan_prioritas" class="kt-select kt-select-sm">
                    <option value="">Semua Prioritas</option>
                    @foreach($prioritas as $pr)
                        <option value="{{ $pr->id }}">{{ $pr->nama }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Pekerjaan</th>
                <th>Batas Waktu</th>
                <th>Leader</th>
                <th>Anggaran &amp; Biaya</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Validasi</th>
                <th class="w-[150px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.programKerja.pekerjaan.modals.form')
    @include('contents.programKerja.pekerjaan.modals.biaya')
    @include('contents.programKerja.pekerjaan.modals.dokumen')
    @include('contents.programKerja.pekerjaan.modals.import')
@endsection

@push('scripts')
    @include('contents.programKerja.pekerjaan.js.datatable')
    @include('contents.programKerja.pekerjaan.js.crud')
    @include('contents.programKerja.pekerjaan.js.biaya')
    @include('contents.programKerja.pekerjaan.js.dokumen')
@endpush
