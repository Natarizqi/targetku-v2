@extends('layouts.app')

@section('title', 'E-Dokumen')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="E-Dokumen" subtitle="Arsip dokumen digital instansi yang dapat diunggah dan diunduh oleh tim terkait">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openEDokumenModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Dokumen
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <x-stat-card
            label="Total Dokumen"
            :value="number_format($summary['totalDokumen'] ?? 0, 0, ',', '.')"
            :meta="($summary['berlampiran'] ?? 0) . ' memiliki lampiran file'"
            :accent="true" />

        <x-stat-card
            label="Total Ukuran Arsip"
            :value="$summary['totalUkuran'] ?? '0 B'"
            meta="Akumulasi ukuran lampiran tersimpan" />

        <x-stat-card
            label="Instansi Berarsip"
            :value="number_format($summary['totalInstansi'] ?? 0, 0, ',', '.')"
            meta="Instansi yang telah mengunggah dokumen" />
    </div>

    <x-datatable-card title="Daftar E-Dokumen" tableId="table_edokumen">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 w-full sm:w-64">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_edokumen">Instansi</label>
                    <select id="filter_instansi_edokumen" class="kt-select kt-select-sm w-full">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot:filters>
        @endif

        <x-slot:thead>
            <tr>
                <th>Dokumen</th>
                <th>Ukuran &amp; Pembaruan</th>
                <th>Instansi</th>
                <th class="w-[125px] text-right">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.eDokumen.modals.form')
@endsection

@push('scripts')
    @include('contents.instansi.eDokumen.js.datatable')
    @include('contents.instansi.eDokumen.js.crud')
    @include('contents.instansi.eDokumen.js.upload')
@endpush
