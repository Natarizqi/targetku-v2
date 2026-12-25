@extends('layouts.app')

@section('title', 'Master Kategori Program Kerja')

@section('content')
    <x-page-header title="Master Kategori Program Kerja" subtitle="Kelola kategori pengelompokan program kerja" />

    <x-datatable-card title="Daftar Kategori Program Kerja" tableId="table_kategori_proker">
        <x-slot:thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Instansi</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#table_kategori_proker').DataTable({
        ajax: { url: '{{ route('kategori-program-kerja.datatable') }}', type: 'POST' },
        columns: [
            { data: 'namaKategoriProgramKerja', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
@endpush
