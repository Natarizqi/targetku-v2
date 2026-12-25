<script>
document.addEventListener('DOMContentLoaded', () => {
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
});

window.openRoleModal = () => {
    const form = document.getElementById('form_role');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('role_id').value = '';
    App.setSelectValue?.('#ubahDataUserLain', 'tidak');
    App.setSelectValue?.('#lihatDataUserLain', 'tidak');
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
    if (window.App?.setSelectValue) {
        App.setSelectValue('#ubahDataUserLain', r.ubah_data_user_lain || 'tidak');
        App.setSelectValue('#lihatDataUserLain', r.lihat_data_user_lain || 'tidak');
    } else {
        document.getElementById('ubahDataUserLain').value = r.ubah_data_user_lain || 'tidak';
        document.getElementById('lihatDataUserLain').value = r.lihat_data_user_lain || 'tidak';
    }
    document.querySelector('#modal_role [data-modal-title]').textContent = 'Ubah Role';
    App.openModal('modal_role');
};
</script>
