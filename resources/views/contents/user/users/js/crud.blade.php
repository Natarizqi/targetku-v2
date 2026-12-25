<script>
document.addEventListener('DOMContentLoaded', () => {
    const formUser = document.getElementById('form_user');
    formUser.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('user_id').value;
        await App.submitAjaxForm(formUser, {
            url: id ? `{{ url('user') }}/${id}/update` : '{{ route('user.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_users',
            modalId: 'modal_user',
        });
    });
});

window.openUserModal = () => {
    const form = document.getElementById('form_user');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('user_id').value = '';
    App.setSelectValue?.('#statusUser', 'aktif');
    App.setSelectValue?.('#create_user_role', []);
    document.querySelector('#modal_user [data-modal-title]').textContent = 'Tambah User';
    document.getElementById('user_create_role_field').classList.remove('hidden');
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
    if (window.App?.setSelectValue) {
        App.setSelectValue('#statusUser', u.is_aktif || 'aktif');
    } else {
        document.getElementById('statusUser').value = u.is_aktif || 'aktif';
    }
    document.getElementById('user_create_role_field').classList.add('hidden');
    document.getElementById('user_password_fields').classList.add('hidden');
    document.getElementById('password').required = false;
    document.getElementById('password_confirmation').required = false;
    document.querySelector('#modal_user [data-modal-title]').textContent = 'Ubah User';
    App.openModal('modal_user');
};
</script>
