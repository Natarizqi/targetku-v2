@extends('layouts.app')

@section('title', 'Grup Permission')

@section('content')
    <x-page-header title="Grup Permission" subtitle="Kelompokkan hak akses permission berdasarkan modul aplikasi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openGrupModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Grup
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Grup Permission" tableId="table_grup_permission">
        <x-slot:thead>
            <tr>
                <th>Nama Grup Permission</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_grup_permission" title="Tambah Grup Permission" size="max-w-[460px]">
        <form id="form_grup_permission" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="grup_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaGrupPermission">Nama Grup Permission</label>
                <input type="text" id="namaGrupPermission" name="namaGrupPermission" class="kt-input" placeholder="Contoh: Program Kerja" required />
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
    $('#table_grup_permission').DataTable({
        ajax: {
            url: '{{ route('grup-permission.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaGrupPermission', name: 'name' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const form = document.getElementById('form_grup_permission');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('grup_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('grup-permission') }}/${id}/update` : '{{ route('grup-permission.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_grup_permission',
            modalId: 'modal_grup_permission',
        });
    });
});

window.openGrupModal = () => {
    const form = document.getElementById('form_grup_permission');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('grup_id').value = '';
    document.querySelector('#modal_grup_permission [data-modal-title]').textContent = 'Tambah Grup Permission';
    App.openModal('modal_grup_permission');
};

window.editGrupPermission = async (id) => {
    const form = document.getElementById('form_grup_permission');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('grup-permission') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }

    document.getElementById('grup_id').value = data.response.id;
    document.getElementById('namaGrupPermission').value = data.response.name || '';
    document.querySelector('#modal_grup_permission [data-modal-title]').textContent = 'Ubah Grup Permission';
    App.openModal('modal_grup_permission');
};
</script>
@endpush
