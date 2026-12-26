@extends('layouts.app')

@section('title', 'Master Jabatan Pegawai')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Master Jabatan Pegawai" subtitle="Kelola daftar jabatan pegawai per instansi">
        <x-slot:actions>
            <a href="{{ route('data-pegawai.unit-kerja.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-office-bag text-sm"></i>
                Master Unit Kerja
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openJabatanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Jabatan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Jabatan" tableId="table_jabatan">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-64">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_jabatan">Instansi</label>
                    <select id="filter_instansi_jabatan" class="kt-select kt-select-sm w-full">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-44">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_jabatan">Status</label>
                <select id="filter_status_jabatan" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Status</option>
                    <option value="Y">Aktif</option>
                    <option value="T">Tidak Aktif</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Nama Jabatan</th>
                <th>Instansi</th>
                <th>Jumlah SDM</th>
                <th>Status</th>
                <th class="w-[100px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.master.jabatan.modals.form')
@endsection

@push('scripts')
    @include('contents.instansi.master.jabatan.js.datatable')
    @include('contents.instansi.master.jabatan.js.crud')
@endpush
