<script>
document.addEventListener('DOMContentLoaded', () => {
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
