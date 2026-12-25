@extends('layouts.app')

@section('title', 'Master Area Kinerja Utama')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Master Area Kinerja Utama" subtitle="Kelola kategori area kinerja utama (AKU) per instansi dan tahun">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openAkuModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Area Kinerja
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.kpi.partials.tabs', ['activeTab' => 'area-kinerja'])

    <x-datatable-card title="Daftar Area Kinerja Utama" tableId="table_aku">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-[220px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_aku_instansi">Instansi</label>
                    <select id="filter_aku_instansi" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-[140px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_aku_tahun">Tahun</label>
                <select id="filter_aku_tahun" class="kt-select kt-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Area Kinerja Utama</th>
                <th>Instansi</th>
                <th>Tahun</th>
                <th>Cakupan</th>
                <th>Daftar KPI</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.kpi.master.areaKinerjaUtama.modals.form')
@endsection

@push('scripts')
    @include('contents.kpi.master.areaKinerjaUtama.js.datatable')
    @include('contents.kpi.master.areaKinerjaUtama.js.crud')
@endpush
