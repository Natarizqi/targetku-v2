@extends('layouts.app')

@section('title', 'Permission')

@section('content')
    <x-page-header title="Manajemen Permission" subtitle="Kelola izin akses dan pemetaan route untuk setiap permission">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openPermissionModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Permission
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Permission" tableId="table_permission">
        <x-slot:thead>
            <tr>
                <th>Nama Permission</th>
                <th>Grup Permission</th>
                <th>Route Terkait</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Create/Edit Permission --}}
    <x-modal id="modal_permission" title="Tambah Permission" size="max-w-[480px]">
        <form id="form_permission" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="permission_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaPermission">Nama Permission</label>
                <input type="text" id="namaPermission" name="namaPermission" class="kt-input" placeholder="Contoh: kpi-lihat" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="grupPermission">Grup Permission</label>
                <select id="grupPermission" name="grupPermission" class="kt-select" required>
                    <option value="">Pilih Grup Permission</option>
                    @foreach($grupPermission as $grup)
                        <option value="{{ $grup->id }}">{{ $grup->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Kelola Route Permission --}}
    <x-modal id="modal_permission_routes" title="Route Permission Terkait" size="max-w-[760px]">
        <div class="flex flex-col gap-5">
            <form id="form_add_route_perm" class="flex flex-col sm:flex-row gap-2.5 items-end">
                @csrf
                <div class="flex flex-col gap-1.5 grow w-full">
                    <label class="kt-form-label text-xs" for="search_route_perm">Cari &amp; Tambahkan Route</label>
                    <div class="flex gap-2">
                        <input type="text" id="search_route_perm" class="kt-input kt-input-sm" placeholder="Ketik nama route lalu cari..." />
                        <button type="button" id="btn_search_route_perm" class="kt-btn kt-btn-outline kt-btn-sm shrink-0">Cari</button>
                    </div>
                    <select id="routePermissionSelect" name="routePermission" class="kt-select mt-1" required>
                        <option value="">Pilih Route Permission</option>
                    </select>
                </div>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm shrink-0">Tambah</button>
            </form>

            <div class="kt-scrollable-x-auto border border-border rounded-lg">
                <table id="table_permission_routes" class="kt-table align-middle text-sm w-full">
                    <thead>
                        <tr>
                            <th>Nama Route</th>
                            <th>Keterangan</th>
                            <th class="w-[70px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
    </x-modal>
@endsection

@push('scripts')
<script>
let activePermissionId = null;
let routeTableInstance = null;

const fetchRouteOptions = async (search = '') => {
    const select = document.getElementById('routePermissionSelect');
    select.innerHTML = '<option value="">Memuat...</option>';
    try {
        const res = await fetch('{{ route('permission.list-route-permission.show') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': App.csrfToken(),
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({ search }),
        });
        const data = await res.json();
        select.innerHTML = '<option value="">Pilih Route Permission</option>';
        (data.response || []).forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            select.appendChild(opt);
        });
    } catch {
        select.innerHTML = '<option value="">Gagal memuat route</option>';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    $('#table_permission').DataTable({
        ajax: {
            url: '{{ route('permission.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaPermission', name: 'name' },
            { data: 'grupPermission', name: 'grup_permission_id', orderable: false, searchable: false },
            { data: 'listRoutePermission', name: 'listRoutePermission', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const form = document.getElementById('form_permission');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('permission_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('permission') }}/${id}/update` : '{{ route('permission.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_permission',
            modalId: 'modal_permission',
        });
    });

    document.getElementById('btn_search_route_perm').addEventListener('click', () => {
        fetchRouteOptions(document.getElementById('search_route_perm').value);
    });

    const formAddRoute = document.getElementById('form_add_route_perm');
    formAddRoute.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activePermissionId) return;
        await App.submitAjaxForm(formAddRoute, {
            url: `{{ url('permission') }}/${activePermissionId}/route-permission/store`,
            method: 'POST',
            tableSelector: '#table_permission_routes',
        });
    });
});

window.openPermissionModal = () => {
    const form = document.getElementById('form_permission');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('permission_id').value = '';
    document.querySelector('#modal_permission [data-modal-title]').textContent = 'Tambah Permission';
    App.openModal('modal_permission');
};

window.editPermission = async (id) => {
    const form = document.getElementById('form_permission');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('permission') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat permission');
        return;
    }

    document.getElementById('permission_id').value = data.response.id;
    document.getElementById('namaPermission').value = data.response.name || '';
    document.getElementById('grupPermission').value = data.response.grup_permission_id || '';
    document.querySelector('#modal_permission [data-modal-title]').textContent = 'Ubah Permission';
    App.openModal('modal_permission');
};

window.openPermissionRoutesModal = async (permissionId, permissionName = '') => {
    activePermissionId = permissionId;
    document.querySelector('#modal_permission_routes [data-modal-title]').textContent = `Route Permission — ${permissionName}`;
    await fetchRouteOptions('');

    const dtUrl = `{{ url('permission-datatable') }}/${permissionId}/list-route-permission`;
    if (routeTableInstance) {
        routeTableInstance.ajax.url(dtUrl).load();
    } else {
        routeTableInstance = $('#table_permission_routes').DataTable({
            ajax: { url: dtUrl, type: 'POST' },
            columns: [
                { data: 'url', name: 'name', render: (d) => `<code class="text-xs bg-muted px-1.5 py-0.5 rounded">${d || ''}</code>` },
                { data: 'keteranganUrl', name: 'keterangan' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
        });
    }

    App.openModal('modal_permission_routes');
};

window.deleteAssignedRoutePermission = (routePermissionId) => {
    if (!activePermissionId) return;
    App.confirmDelete(`{{ url('permission') }}/${activePermissionId}/route-permission/${routePermissionId}/destroy`, {
        title: 'Lepas route dari permission?',
        tableSelector: '#table_permission_routes',
    });
};
</script>
@endpush
