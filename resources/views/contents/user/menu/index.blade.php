@extends('layouts.app')

@section('title', 'Manajemen Menu')

@section('content')
    <x-page-header title="Manajemen Menu" subtitle="Atur struktur menu navigasi sidebar, ikon, urutan, dan hak akses permission">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openMenuModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Menu
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Struktur Menu Sidebar" tableId="table_menu">
        <x-slot:thead>
            <tr>
                <th class="min-w-[200px]">Nama Menu</th>
                <th class="w-[90px]">Tipe</th>
                <th class="min-w-[160px]">Route / URL</th>
                <th class="min-w-[120px]">Parent</th>
                <th class="w-[64px]">Ikon</th>
                <th class="min-w-[200px] max-w-[240px]">Hak Akses</th>
                <th class="w-[70px]">Urutan</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.user.menu.modals.form')
@endsection

@push('scripts')
    @include('contents.user.menu.js.datatable')
    @include('contents.user.menu.js.crud')
    @include('contents.user.menu.js.iconPicker')
@endpush
