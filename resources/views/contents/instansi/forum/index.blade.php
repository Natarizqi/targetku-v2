@extends('layouts.app')

@section('title', 'Kelola Forum Diskusi')

@section('content')
    <x-page-header title="Forum Diskusi" subtitle="Kelola topik bahasan Anda atau jelajahi seluruh diskusi instansi">
        <x-slot:actions>
            <a href="{{ route('forum.semua-bahasan') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-messages text-sm"></i>
                Semua Bahasan
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openForumModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Buat Bahasan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Bahasan Saya" tableId="table_forum">
        <x-slot:thead>
            <tr>
                <th>Judul Bahasan</th>
                <th>Penulis</th>
                <th>Forum</th>
                <th class="w-28 text-end">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    @include('contents.instansi.forum.modals.form')
@endsection

@push('scripts')
    @include('contents.instansi.forum.js.datatable')
    @include('contents.instansi.forum.js.crud')
@endpush
