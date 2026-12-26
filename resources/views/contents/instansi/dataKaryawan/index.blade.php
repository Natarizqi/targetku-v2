@extends('layouts.app')

@section('title', 'Data Karyawan / Anggota')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Data Karyawan / Anggota" subtitle="Kelola master karyawan pelaksana pekerjaan (tanpa akun login) dan pantau beban tugas lintas program kerja">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openKaryawanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Karyawan
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <x-stat-card
            label="Total Karyawan"
            :value="number_format($summary['total'] ?? 0, 0, ',', '.')"
            :meta="($summary['nonaktif'] ?? 0) . ' tidak aktif'" />

        <x-stat-card
            label="Karyawan Aktif"
            :value="number_format($summary['aktif'] ?? 0, 0, ',', '.')"
            :meta="($summary['total'] ?? 0) > 0 ? round((($summary['aktif'] ?? 0) / $summary['total']) * 100) . '% siap ditugaskan' : 'Belum ada data'"
            :accent="true" />

        <x-stat-card
            label="Sedang Bertugas"
            :value="number_format($summary['bertugas'] ?? 0, 0, ',', '.')"
            meta="Memiliki pekerjaan aktif/berjalan" />

        <x-stat-card
            label="Belum Terlibat Tugas"
            :value="number_format($summary['belumBertugas'] ?? 0, 0, ',', '.')"
            meta="Belum ditugaskan pada pekerjaan" />
    </div>

    <x-datatable-card title="Daftar Karyawan / Anggota" subtitle="Karyawan yang ditambahkan cepat dari modal Pekerjaan juga otomatis tercatat di daftar ini" tableId="table_karyawan">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-64">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_karyawan">Instansi</label>
                    <select id="filter_instansi_karyawan" class="kt-select kt-select-sm w-full">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}" @selected((int) ($selectedInstansiId ?? 0) === (int) $inst->id)>{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-56">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_unit_karyawan">Unit Kerja</label>
                <select id="filter_unit_karyawan" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Unit Kerja</option>
                    @foreach($unitKerjas as $uk)
                        <option value="{{ $uk->id }}">{{ $uk->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-44">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_karyawan">Status</label>
                <select id="filter_status_karyawan" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Status</option>
                    <option value="Y">Aktif</option>
                    <option value="T">Tidak Aktif</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Karyawan</th>
                <th>Jabatan &amp; Unit Kerja</th>
                <th>Beban Pekerjaan</th>
                <th>Status</th>
                <th class="w-[100px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.dataKaryawan.modals.form')
@endsection

@push('scripts')
    @include('contents.instansi.dataKaryawan.js.datatable')
    @include('contents.instansi.dataKaryawan.js.crud')
@endpush
