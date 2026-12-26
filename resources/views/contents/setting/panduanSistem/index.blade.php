@extends('layouts.app')

@section('title', 'Kelola Panduan Sistem')

@section('content')
    <x-page-header title="Kelola Panduan Sistem"
                   subtitle="Atur dokumentasi penggunaan, panduan langkah demi langkah, dan berkas lampiran platform">
        <x-slot:actions>
            <a href="{{ route('list-panduan-sistem.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-eye text-sm"></i>
                Lihat Katalog
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPanduanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Panduan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Panduan Sistem" table-id="panduan-sistem-table">
        <x-slot:thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th class="w-28">Detail</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.setting.panduanSistem.modals.form')
    @include('contents.setting.panduanSistem.modals.detail')
@endsection

@push('scripts')
    @include('contents.setting.panduanSistem.js.datatable')
    @include('contents.setting.panduanSistem.js.crud')
@endpush
