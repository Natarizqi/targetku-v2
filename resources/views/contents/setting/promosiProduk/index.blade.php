@extends('layouts.app')

@section('title', 'Kelola Promosi Produk')

@section('content')
    <x-page-header title="Kelola Promosi Produk"
                   subtitle="Atur materi promosi produk dan penawaran khusus yang tampil di katalog pengguna">
        <x-slot:actions>
            <a href="{{ route('list-promosi-produk.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-eye text-sm"></i>
                Lihat Katalog
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPromosiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Promosi
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Promosi Produk" table-id="promosi-produk-table">
        <x-slot:thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th class="w-28">Detail</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.setting.promosiProduk.modals.form')
    @include('contents.setting.promosiProduk.modals.detail')
@endsection

@push('scripts')
    @include('contents.setting.promosiProduk.js.datatable')
    @include('contents.setting.promosiProduk.js.crud')
@endpush
