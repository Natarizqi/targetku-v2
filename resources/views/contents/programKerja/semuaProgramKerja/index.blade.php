@extends('layouts.app')

@section('title', 'Semua Program Kerja')

@section('content')
    @php $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin'; @endphp

    <x-page-header title="Semua Program Kerja" subtitle="Kelola seluruh program kerja, penanggung jawab, tenggat waktu, anggaran, dan ekspor laporan">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportProker('excel')">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </button>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportProker('pdf')">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </button>
            <a href="{{ route('program-kerja.rencana-terpadu.index') }}" class="kt-btn kt-btn-outline kt-btn-sm border-primary/40 text-primary hover:bg-primary/5">
                <i class="ki-filled ki-abstract-26 text-sm"></i>
                Rencana Terpadu
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openProkerModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Program Kerja
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.programKerja.partials.tabs', ['activeTab' => 'semua'])

    <div class="mb-6">
        @livewire('program-kerja.statistik-semua-program-kerja')
    </div>

    <x-datatable-card title="Daftar Program Kerja" tableId="table_semua_proker">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 w-full sm:w-[210px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_proker_instansi">Instansi</label>
                    <select id="filter_proker_instansi" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 w-full sm:w-[140px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_proker_tahun">Tahun</label>
                <select id="filter_proker_tahun" class="kt-select kt-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-[160px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_proker_status">Status Pengerjaan</label>
                <select id="filter_proker_status" class="kt-select kt-select-sm">
                    <option value="">Semua Status</option>
                    <option value="berjalan">Berjalan</option>
                    <option value="pending">Pending</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Program Kerja</th>
                <th>Waktu</th>
                <th>Anggaran</th>
                <th>Leader</th>
                <th>Progres</th>
                <th>Instansi</th>
                <th>Status</th>
                <th>Buka</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.programKerja.semuaProgramKerja.modals.form')
@endsection

@push('scripts')
    @include('contents.programKerja.semuaProgramKerja.js.datatable')
    @include('contents.programKerja.semuaProgramKerja.js.crud')
    @include('contents.programKerja.semuaProgramKerja.js.status')
    @include('contents.programKerja.semuaProgramKerja.js.export')
@endpush
