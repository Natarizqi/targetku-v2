@extends('layouts.app')

@section('title', 'Master Unit Kerja')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Master Unit Kerja" subtitle="Kelola daftar unit kerja atau divisi per instansi">
        <x-slot:actions>
            <a href="{{ route('data-pegawai.jabatan.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-badge text-sm"></i>
                Master Jabatan
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openUnitKerjaModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Unit Kerja
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Unit Kerja" tableId="table_unit_kerja">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-64">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_unit">Instansi</label>
                    <select id="filter_instansi_unit" class="kt-select kt-select-sm w-full">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-44">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_unit">Status</label>
                <select id="filter_status_unit" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Status</option>
                    <option value="Y">Aktif</option>
                    <option value="T">Tidak Aktif</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Nama Unit Kerja</th>
                <th>Instansi</th>
                <th>Jumlah SDM</th>
                <th>Status</th>
                <th class="w-[100px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.master.unitKerja.modals.form')
@endsection

@push('scripts')
    @include('contents.instansi.master.unitKerja.js.datatable')
    @include('contents.instansi.master.unitKerja.js.crud')
@endpush
