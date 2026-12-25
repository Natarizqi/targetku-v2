@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
    <x-page-header title="Manajemen User" subtitle="Kelola akun pengguna sistem, status aktif, password, dan role akses">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openUserModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah User
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar User" tableId="table_users">
        <x-slot:thead>
            <tr>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Status</th>
                <th>Role</th>
                <th class="w-[140px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Create / Edit User --}}
    <x-modal id="modal_user" title="Tambah User" size="max-w-[540px]">
        <form id="form_user" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="user_id" value="" />

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="username">Username</label>
                    <input type="text" id="username" name="username" class="kt-input" placeholder="Username login" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="namaUser">Nama Lengkap</label>
                    <input type="text" id="namaUser" name="namaUser" class="kt-input" placeholder="Nama lengkap" required />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="email">Email</label>
                    <input type="email" id="email" name="email" class="kt-input" placeholder="nama@email.com" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="noHp">No. HP</label>
                    <input type="text" id="noHp" name="noHp" class="kt-input" placeholder="08xxxxxxxxxx" />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="statusUser">Status Akun</label>
                <select id="statusUser" name="statusUser" class="kt-select" required>
                    <option value="aktif">Aktif</option>
                    <option value="tidak">Tidak Aktif</option>
                </select>
            </div>

            <div id="user_password_fields" class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="password">Password</label>
                    <input type="password" id="password" name="password" class="kt-input" placeholder="Minimal 8 karakter" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="kt-input" placeholder="Ulangi password" />
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Ganti Password User --}}
    <x-modal id="modal_user_password" title="Ganti Password User" size="max-w-[440px]">
        <form id="form_user_password" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="pw_user_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="pw_password">Password Baru</label>
                <input type="password" id="pw_password" name="password" class="kt-input" placeholder="Minimal 8 karakter" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="pw_password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="pw_password_confirmation" name="password_confirmation" class="kt-input" placeholder="Ulangi password baru" required />
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui Password</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Assign Role --}}
    <x-modal id="modal_user_role" title="Atur Role User" size="max-w-[440px]">
        <form id="form_user_role" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="role_user_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="user_role_select">Pilih Role</label>
                <select id="user_role_select" name="role[]" class="kt-select min-h-[140px]" multiple required>
                    @foreach($role as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-muted-foreground">Tahan Ctrl/Cmd untuk memilih lebih dari satu role.</span>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Role</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#table_users').DataTable({
        ajax: {
            url: '{{ route('user.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'username', name: 'username' },
            { data: 'nama', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'status', name: 'is_aktif', orderable: false, searchable: false },
            { data: 'role', name: 'role', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const formUser = document.getElementById('form_user');
    formUser.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('user_id').value;
        const url = id ? `{{ url('user') }}/${id}/update` : '{{ route('user.store') }}';
        const method = id ? 'PUT' : 'POST';

        await App.submitAjaxForm(formUser, {
            url,
            method,
            tableSelector: '#table_users',
            modalId: 'modal_user',
        });
    });

    const formPw = document.getElementById('form_user_password');
    formPw.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('pw_user_id').value;
        await App.submitAjaxForm(formPw, {
            url: `{{ url('user') }}/${id}/ganti-password`,
            method: 'PUT',
            modalId: 'modal_user_password',
        });
    });

    const formRole = document.getElementById('form_user_role');
    formRole.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('role_user_id').value;
        await App.submitAjaxForm(formRole, {
            url: `{{ url('user') }}/${id}/role`,
            method: 'POST',
            tableSelector: '#table_users',
            modalId: 'modal_user_role',
        });
    });
});

window.openUserModal = () => {
    const form = document.getElementById('form_user');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('user_id').value = '';
    document.querySelector('#modal_user [data-modal-title]').textContent = 'Tambah User';
    document.getElementById('user_password_fields').classList.remove('hidden');
    document.getElementById('password').required = true;
    document.getElementById('password_confirmation').required = true;
    App.openModal('modal_user');
};

window.editUser = async (id) => {
    const form = document.getElementById('form_user');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('user') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data user');
        return;
    }

    const u = data.response;
    document.getElementById('user_id').value = u.id;
    document.getElementById('username').value = u.username || '';
    document.getElementById('namaUser').value = u.name || '';
    document.getElementById('email').value = u.email || '';
    document.getElementById('noHp').value = u.nohp || '';
    document.getElementById('statusUser').value = u.is_aktif || 'aktif';
    document.getElementById('user_password_fields').classList.add('hidden');
    document.getElementById('password').required = false;
    document.getElementById('password_confirmation').required = false;
    document.querySelector('#modal_user [data-modal-title]').textContent = 'Ubah User';
    App.openModal('modal_user');
};

window.openUserPasswordModal = (id) => {
    const form = document.getElementById('form_user_password');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('pw_user_id').value = id;
    App.openModal('modal_user_password');
};

window.openUserRoleModal = (id, roleIds = []) => {
    const form = document.getElementById('form_user_role');
    App.clearFormErrors(form);
    document.getElementById('role_user_id').value = id;
    const select = document.getElementById('user_role_select');
    Array.from(select.options).forEach((opt) => {
        opt.selected = roleIds.includes(Number(opt.value));
    });
    App.openModal('modal_user_role');
};
</script>
@endpush
