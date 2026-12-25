@extends('layouts.app')

@section('title', 'Master Jenis Pekerjaan')

@section('content')
    <x-page-header title="Master Jenis Pekerjaan" subtitle="Kelola referensi kategori jenis pekerjaan pada program kerja">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openJenisPekerjaanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Jenis Pekerjaan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Jenis Pekerjaan" tableId="table_jenis_pekerjaan">
        <x-slot:thead>
            <tr>
                <th>Nama Jenis Pekerjaan</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_jenis_pekerjaan" title="Tambah Jenis Pekerjaan" size="max-w-[460px]">
        <form id="form_jenis_pekerjaan" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="jenis_pekerjaan_id" value="" />
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaJenisPekerjaan">Nama Jenis Pekerjaan</label>
                <input type="text" id="namaJenisPekerjaan" name="namaJenisPekerjaan" class="kt-input" placeholder="Contoh: Rapat Koordinasi" required />
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#table_jenis_pekerjaan').DataTable({
        ajax: { url: '{{ route('jenis-pekerjaan.datatable') }}', type: 'POST' },
        columns: [
            { data: 'namaJenisPekerjaan', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('form_jenis_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('jenis_pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: id ? `{{ url('master-jenis-pekerjaan') }}/${id}/update` : '{{ route('jenis-pekerjaan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_jenis_pekerjaan',
            modalId: 'modal_jenis_pekerjaan',
        });
    });
});

window.openJenisPekerjaanModal = () => {
    const f = document.getElementById('form_jenis_pekerjaan');
    f.reset(); App.clearFormErrors(f);
    document.getElementById('jenis_pekerjaan_id').value = '';
    document.querySelector('#modal_jenis_pekerjaan [data-modal-title]').textContent = 'Tambah Jenis Pekerjaan';
    App.openModal('modal_jenis_pekerjaan');
};

window.editJenisPekerjaan = async (id) => {
    const res = await fetch(`{{ url('master-jenis-pekerjaan') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat data');
    document.getElementById('jenis_pekerjaan_id').value = id;
    document.getElementById('namaJenisPekerjaan').value = data.response.namaJenisPekerjaan || '';
    document.querySelector('#modal_jenis_pekerjaan [data-modal-title]').textContent = 'Ubah Jenis Pekerjaan';
    App.openModal('modal_jenis_pekerjaan');
};
</script>
@endpush
