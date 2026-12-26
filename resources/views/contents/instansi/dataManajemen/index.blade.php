@extends('layouts.app')

@section('title', 'Data Manajemen SDM')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Data Manajemen SDM" subtitle="Kelola personel manajemen per instansi, jabatan, unit kerja, reset akun, dan impor Excel">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="App.openModal('modal_import_manajemen')">
                <i class="ki-filled ki-file-up text-sm"></i>
                Impor Excel
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openManajemenModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah SDM
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <x-stat-card
            label="Total SDM"
            :value="number_format($summary['total'] ?? 0, 0, ',', '.')"
            :meta="($summary['nonaktif'] ?? 0) . ' tidak aktif'" />

        <x-stat-card
            label="SDM Aktif"
            :value="number_format($summary['aktif'] ?? 0, 0, ',', '.')"
            :meta="($summary['total'] ?? 0) > 0 ? round((($summary['aktif'] ?? 0) / $summary['total']) * 100) . '% dari total personel' : 'Belum ada data'"
            :accent="true" />

        <x-stat-card
            label="Subscribe Aktif"
            :value="number_format($summary['subscribeAktif'] ?? 0, 0, ',', '.')"
            meta="Personel dengan masa aktif berjalan" />

        <x-stat-card
            label="Kuota SDM"
            :value="!empty($summary['isSingleInstansi']) ? (($summary['total'] ?? 0) . ' / ' . ($summary['kuotaMax'] ?? 50)) : (($summary['kuotaMax'] ?? 50) . ' / instansi')"
            :meta="!empty($summary['isSingleInstansi']) ? ('Sisa ' . max(0, ($summary['kuotaMax'] ?? 50) - ($summary['total'] ?? 0)) . ' slot instansi ini') : 'Batas maksimal per instansi'" />
    </div>

    <x-datatable-card title="Daftar Manajemen SDM" tableId="table_manajemen">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-64">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_manajemen">Instansi</label>
                    <select id="filter_instansi_manajemen" class="kt-select kt-select-sm w-full">
                        <option value="semua">Semua Instansi</option>
                        @foreach($instansiManajemen as $inst)
                            <option value="{{ $inst->id }}" @selected((int) ($selectedInstansiId ?? 0) === (int) $inst->id)>{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-56">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_unit_kerja_manajemen">Unit Kerja</label>
                <select id="filter_unit_kerja_manajemen" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Unit Kerja</option>
                    @foreach($unitKerjas as $uk)
                        <option value="{{ $uk->id }}" data-instansi="{{ $uk->instansi_id }}">{{ $uk->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-44">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_status_manajemen">Status</label>
                <select id="filter_status_manajemen" class="kt-select kt-select-sm w-full">
                    <option value="">Semua Status</option>
                    <option value="Y">Aktif</option>
                    <option value="N">Tidak Aktif</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Identitas SDM</th>
                <th>Jabatan &amp; Unit Kerja</th>
                <th>Kontak</th>
                <th>Subscribe</th>
                <th>Status</th>
                <th class="w-[155px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.dataManajemen.modals.form')
    @include('contents.instansi.dataManajemen.modals.preview')
    @include('contents.instansi.dataManajemen.modals.subscribe')
    @include('contents.instansi.dataManajemen.modals.import')
@endsection

@push('scripts')
    @include('contents.instansi.dataManajemen.js.datatable')
    @include('contents.instansi.dataManajemen.js.crud')
    @include('contents.instansi.dataManajemen.js.preview')
    @include('contents.instansi.dataManajemen.js.subscribe')
    @include('contents.instansi.dataManajemen.js.import')
@endpush
