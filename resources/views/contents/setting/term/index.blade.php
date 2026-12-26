@extends('layouts.app')

@section('title', 'Syarat & Kebijakan')

@section('content')
    <x-page-header title="Syarat & Kebijakan (Term)"
                   subtitle="Kelola dokumen Kebijakan Privasi, Syarat & Ketentuan, serta Lisensi platform">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openTermModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Dokumen
            </button>
        </x-slot:actions>
    </x-page-header>

    @include('contents.setting.partials.systemTabs', ['activeTab' => 'term'])

    <x-datatable-card title="Daftar Dokumen Term" table-id="term-table">
        <x-slot:thead>
            <tr>
                <th>Judul Dokumen</th>
                <th>Slug</th>
                <th class="w-32 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.setting.term.modals.form')
    @include('contents.setting.term.modals.preview')
@endsection

@push('scripts')
    @include('contents.setting.term.js.datatable')
    @include('contents.setting.term.js.crud')
@endpush
