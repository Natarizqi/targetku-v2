<script>
document.addEventListener('DOMContentLoaded', () => {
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
});

window.openPermissionModal = () => {
    const form = document.getElementById('form_permission');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('permission_id').value = '';
    App.setSelectValue?.('#grupPermission', '');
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
    if (window.App?.setSelectValue) {
        App.setSelectValue('#grupPermission', data.response.grup_permission_id || '');
    } else {
        document.getElementById('grupPermission').value = data.response.grup_permission_id || '';
    }
    document.querySelector('#modal_permission [data-modal-title]').textContent = 'Ubah Permission';
    App.openModal('modal_permission');
};
</script>
