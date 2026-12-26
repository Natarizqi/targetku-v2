@extends('layouts.app')

@section('title', 'Master Prioritas Pekerjaan')

@section('content')
    @php $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin'; @endphp

    <x-page-header title="Master Prioritas Pekerjaan" subtitle="Kelola tingkat prioritas pekerjaan per instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPrioritasModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Prioritas
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.programKerja.partials.tabs', ['activeTab' => 'prioritas'])

    <x-datatable-card title="Daftar Prioritas Pekerjaan" tableId="table_prioritas">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 w-full sm:w-[220px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_prioritas">Instansi</label>
                    <select id="filter_instansi_prioritas" class="kt-select kt-select-sm">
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
                <th>Nama Prioritas</th>
                <th>Instansi</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.programKerja.master.prioritasPekerjaan.modals.form')
@endsection

@push('scripts')
    @include('contents.programKerja.master.prioritasPekerjaan.js.datatable')
    @include('contents.programKerja.master.prioritasPekerjaan.js.crud')
@endpush
