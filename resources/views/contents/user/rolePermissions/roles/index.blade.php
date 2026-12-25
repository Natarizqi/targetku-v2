@extends('layouts.app')

@section('title', 'Manajemen Role')

@section('content')
    <x-page-header title="Manajemen Role" subtitle="Kelola role pengguna, kebijakan akses lintas user, dan daftar permission per role">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openRoleModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Role
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Role" tableId="table_role">
        <x-slot:thead>
            <tr>
                <th>Nama Role</th>
                <th>Ubah Data User Lain</th>
                <th>Lihat Data User Lain</th>
                <th>Permission</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Create / Edit Role --}}
    <x-modal id="modal_role" title="Tambah Role" size="max-w-[480px]">
        <form id="form_role" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="role_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaRole">Nama Role</label>
                <input type="text" id="namaRole" name="namaRole" class="kt-input" placeholder="Contoh: Admin Instansi" required />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="ubahDataUserLain">Ubah Data User Lain</label>
                    <select id="ubahDataUserLain" name="ubahDataUserLain" class="kt-select" required>
                        <option value="tidak">Tidak</option>
                        <option value="ya">Ya</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="lihatDataUserLain">Lihat Data User Lain</label>
                    <select id="lihatDataUserLain" name="lihatDataUserLain" class="kt-select" required>
                        <option value="tidak">Tidak</option>
                        <option value="ya">Ya</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Assign Permission to Role --}}
    <x-modal id="modal_role_permission" title="Atur Permission Role" size="max-w-[840px]">
        <form id="form_role_permission" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="perm_role_id" value="" />

            <div class="flex items-center justify-between gap-2 pb-2 border-b border-border">
                <span class="text-xs text-secondary-foreground">Centang permission yang diizinkan untuk role ini.</span>
                <div class="flex items-center gap-2">
                    <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="toggleAllRolePermissions(true)">Pilih Semua</button>
                    <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="toggleAllRolePermissions(false)">Kosongkan</button>
                </div>
            </div>

            @livewire('user.list-permission-role')

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Permission</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#table_role').DataTable({
        ajax: {
            url: '{{ route('role.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaRole', name: 'name' },
            { data: 'ubahDataUserLain', name: 'ubah_data_user_lain' },
            { data: 'lihatDataUserLain', name: 'lihat_data_user_lain' },
            { data: 'listPermission', name: 'listPermission', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const formRole = document.getElementById('form_role');
    formRole.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('role_id').value;
        await App.submitAjaxForm(formRole, {
            url: id ? `{{ url('role') }}/${id}/update` : '{{ route('role.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_role',
            modalId: 'modal_role',
        });
    });

    const formRolePerm = document.getElementById('form_role_permission');
    formRolePerm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const roleId = document.getElementById('perm_role_id').value;
        if (!roleId) return;

        await App.submitAjaxForm(formRolePerm, {
            url: `{{ url('role') }}/${roleId}/permission/store`,
            method: 'POST',
            modalId: 'modal_role_permission',
        });
    });
});

window.openRoleModal = () => {
    const form = document.getElementById('form_role');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('role_id').value = '';
    document.querySelector('#modal_role [data-modal-title]').textContent = 'Tambah Role';
    App.openModal('modal_role');
};

window.editRole = async (id) => {
    const form = document.getElementById('form_role');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('role') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat role');
        return;
    }

    const r = data.response;
    document.getElementById('role_id').value = r.id;
    document.getElementById('namaRole').value = r.name || '';
    document.getElementById('ubahDataUserLain').value = r.ubah_data_user_lain || 'tidak';
    document.getElementById('lihatDataUserLain').value = r.lihat_data_user_lain || 'tidak';
    document.querySelector('#modal_role [data-modal-title]').textContent = 'Ubah Role';
    App.openModal('modal_role');
};

window.openRolePermissionModal = async (roleId, roleName = '') => {
    document.getElementById('perm_role_id').value = roleId;
    document.querySelector('#modal_role_permission [data-modal-title]').textContent = `Permission Role — ${roleName}`;
    toggleAllRolePermissions(false);

    try {
        const res = await fetch(`{{ url('role') }}/${roleId}/list-permission`, { headers: { Accept: 'application/json' } });
        const data = await res.json();
        const activeNames = (data.response || []).map((p) => p.name);
        document.querySelectorAll('#form_role_permission input[name="permission[]"]').forEach((cb) => {
            cb.checked = activeNames.includes(cb.value);
        });
    } catch {
        App.toast('error', 'Gagal memuat daftar permission role');
    }

    App.openModal('modal_role_permission');
};

window.toggleAllRolePermissions = (checked) => {
    document.querySelectorAll('#form_role_permission input[name="permission[]"]').forEach((cb) => {
        cb.checked = checked;
    });
};

window.toggleGroupPermissions = (groupId, checked) => {
    document.querySelectorAll(`#form_role_permission input[data-group-id="${groupId}"]`).forEach((cb) => {
        cb.checked = checked;
    });
};
</script>
@endpush
