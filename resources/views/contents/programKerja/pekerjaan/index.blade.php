@extends('layouts.app')

@section('title', 'Pekerjaan Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="inline-flex items-center p-1 rounded-lg bg-muted/60 border border-border" role="tablist" aria-label="Mode Tampilan Pekerjaan">
            <button type="button"
                    id="btn_view_table"
                    data-pekerjaan-view="table"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium transition-colors bg-card text-foreground shadow-xs">
                <i class="ki-filled ki-row-horizontal text-xs"></i>
                <span>Tabel</span>
            </button>
            <button type="button"
                    id="btn_view_kanban"
                    data-pekerjaan-view="kanban"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-secondary-foreground hover:text-foreground">
                <i class="ki-filled ki-kanban text-xs"></i>
                <span>Kanban</span>
            </button>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('program-kerja.pekerjaan.export-excel', $programKerja->id) }}" target="_blank" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a href="{{ route('program-kerja.pekerjaan.export-pdf', $programKerja->id) }}" target="_blank" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
            @if($canManageProker ?? false)
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="App.openModal('modal_import_pekerjaan')">
                    <i class="ki-filled ki-file-up text-sm"></i>
                    Impor
                </button>
                <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPekerjaanModal()">
                    <i class="ki-filled ki-plus text-sm"></i>
                    Tambah Pekerjaan
                </button>
            @endif
        </div>
    </div>

    {{-- Mode Tabel --}}
    <div id="pekerjaan_table_view">
        <x-datatable-card title="Daftar Pekerjaan" tableId="table_pekerjaan">
            <x-slot:filters>
                <div class="flex flex-col gap-1 w-full sm:w-[180px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_pekerjaan_status">Status Pekerjaan</label>
                    <select id="filter_pekerjaan_status" class="kt-select kt-select-sm">
                        <option value="">Semua Status</option>
                        <option value="todo">Daftar Tunggu</option>
                        <option value="doing">Sedang Dikerjakan</option>
                        <option value="done">Selesai</option>
                        <option value="pending">Ditunda</option>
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
                    <th>Leader &amp; Tim</th>
                    <th>Batas Waktu</th>
                    <th>Realisasi Biaya</th>
                    <th>Status &amp; Validasi</th>
                    <th class="w-[140px]">Aksi</th>
                </tr>
            </x-slot:thead>
        </x-datatable-card>
    </div>

    {{-- Mode Kanban --}}
    @include('contents.programKerja.pekerjaan.partials.kanban')

    @include('contents.programKerja.pekerjaan.modals.form')
    @include('contents.programKerja.pekerjaan.modals.detail')
    @include('contents.programKerja.pekerjaan.modals.anggota')
    @include('contents.programKerja.pekerjaan.modals.biaya')
    @include('contents.programKerja.pekerjaan.modals.dokumen')
    @include('contents.programKerja.pekerjaan.modals.import')
@endsection

@push('scripts')
    @include('contents.programKerja.pekerjaan.js.datatable')
    @include('contents.programKerja.pekerjaan.js.status')
    @include('contents.programKerja.pekerjaan.js.kanban')
    @include('contents.programKerja.pekerjaan.js.crud')
    @include('contents.programKerja.pekerjaan.js.detail')
    @include('contents.programKerja.pekerjaan.js.anggota')
    @include('contents.programKerja.pekerjaan.js.biaya')
    @include('contents.programKerja.pekerjaan.js.dokumen')
@endpush
