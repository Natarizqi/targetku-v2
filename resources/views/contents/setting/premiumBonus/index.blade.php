@extends('layouts.app')

@section('title', 'Kelola Premium Bonus')

@section('content')
    <x-page-header title="Kelola Premium Bonus"
                   subtitle="Atur materi bonus premium, status unggulan, thumbnail, dan file lampiran untuk pengguna aktif">
        <x-slot:actions>
            <a href="{{ route('list-premium-bonus.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-eye text-sm"></i>
                Lihat Katalog
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openBonusModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Bonus
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Premium Bonus" table-id="premium-bonus-table">
        <x-slot:filters>
            <select id="filter_bonus_unggulan" class="kt-select kt-select-sm w-44">
                <option value="">Semua Status</option>
                <option value="ya">Unggulan</option>
                <option value="tidak">Reguler</option>
            </select>
        </x-slot:filters>
        <x-slot:thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th class="w-28">Unggulan</th>
                <th class="w-28">Detail</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.setting.premiumBonus.modals.form')
    @include('contents.setting.premiumBonus.modals.detail')
@endsection

@push('scripts')
    @include('contents.setting.premiumBonus.js.datatable')
    @include('contents.setting.premiumBonus.js.crud')
@endpush
