@extends('layouts.app')

@section('title', 'Route Permission')

@section('content')
    <x-page-header title="Route Permission" subtitle="Daftar named route Laravel yang diproteksi oleh middleware hak akses">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openRoutePermModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Route
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Route Permission" tableId="table_route_permission">
        <x-slot:thead>
            <tr>
                <th>Nama Route / URL</th>
                <th>Keterangan</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_route_permission" title="Tambah Route Permission" size="max-w-[480px]">
        <form id="form_route_permission" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="route_perm_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="permissionRoute">Nama Route</label>
                <input type="text" id="permissionRoute" name="permissionRoute" class="kt-input" placeholder="Contoh: data-kpi.index" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" class="kt-input" placeholder="Deskripsi singkat fungsi route" required />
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
    $('#table_route_permission').DataTable({
        ajax: {
            url: '{{ route('route-permission.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'url', name: 'name', render: (d) => `<code class="text-xs bg-muted px-1.5 py-0.5 rounded">${d || ''}</code>` },
            { data: 'keteranganUrl', name: 'keterangan' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const form = document.getElementById('form_route_permission');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('route_perm_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('route-permission') }}/${id}/update` : '{{ route('route-permission.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_route_permission',
            modalId: 'modal_route_permission',
        });
    });
});

window.openRoutePermModal = () => {
    const form = document.getElementById('form_route_permission');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('route_perm_id').value = '';
    document.querySelector('#modal_route_permission [data-modal-title]').textContent = 'Tambah Route Permission';
    App.openModal('modal_route_permission');
};

window.editRoutePermission = async (id) => {
    const form = document.getElementById('form_route_permission');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('route-permission') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }

    document.getElementById('route_perm_id').value = data.response.id;
    document.getElementById('permissionRoute').value = data.response.name || '';
    document.getElementById('keterangan').value = data.response.keterangan || '';
    document.querySelector('#modal_route_permission [data-modal-title]').textContent = 'Ubah Route Permission';
    App.openModal('modal_route_permission');
};
</script>
@endpush
