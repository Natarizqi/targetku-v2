@extends('layouts.app')

@section('title', 'Master Jenis Pekerjaan')

@section('content')
    <x-page-header title="Master Jenis Pekerjaan" subtitle="Kelola referensi kategori jenis pekerjaan pada program kerja">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openJenisPekerjaanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Jenis Pekerjaan
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.programKerja.partials.tabs', ['activeTab' => 'jenis-pekerjaan'])

    <x-datatable-card title="Daftar Jenis Pekerjaan" tableId="table_jenis_pekerjaan">
        <x-slot:thead>
            <tr>
                <th>Nama Jenis Pekerjaan</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.programKerja.master.jenisPekerjaan.modals.form')
@endsection

@push('scripts')
    @include('contents.programKerja.master.jenisPekerjaan.js.datatable')
    @include('contents.programKerja.master.jenisPekerjaan.js.crud')
@endpush
