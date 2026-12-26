<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_prioritas').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('prioritas_id').value;
        await App.submitAjaxForm(e.target, {
            url: id ? `{{ url('master-prioritas-pekerjaan') }}/${id}/update` : '{{ route('prioritas-pekerjaan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_prioritas',
            modalId: 'modal_prioritas',
        });
    });
});

window.openPrioritasModal = () => {
    const f = document.getElementById('form_prioritas');
    f.reset();
    App.clearFormErrors(f);
    document.getElementById('prioritas_id').value = '';
    if (document.getElementById('prioritas_instansiId')) App.setSelectValue?.('#prioritas_instansiId', '');
    document.querySelector('#modal_prioritas [data-modal-title]').textContent = 'Tambah Prioritas Pekerjaan';
    App.openModal('modal_prioritas');
};

window.editPrioritas = async (id) => {
    const f = document.getElementById('form_prioritas');
    App.clearFormErrors(f);
    const res = await fetch(`{{ url('master-prioritas-pekerjaan') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat data');
    document.getElementById('prioritas_id').value = id;
    document.getElementById('namaPrioritasPekerjaan').value = data.response.namaPrioritasPekerjaan || '';
    if (document.getElementById('prioritas_instansiId')) {
        App.setSelectValue?.('#prioritas_instansiId', data.response.instansiId || '');
    }
    document.querySelector('#modal_prioritas [data-modal-title]').textContent = 'Ubah Prioritas Pekerjaan';
    App.openModal('modal_prioritas');
};
</script>
