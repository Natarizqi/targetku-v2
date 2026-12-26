<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_jabatan');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('jabatan_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('master-jabatan-pegawai') }}/${id}/update` : '{{ route('data-pegawai.jabatan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_jabatan',
            modalId: 'modal_jabatan',
        });
    });
});

window.openJabatanModal = () => {
    const form = document.getElementById('form_jabatan');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('jabatan_id').value = '';
    const filterInst = document.getElementById('filter_instansi_jabatan')?.value || '';
    if (document.getElementById('jabatan_instansiId')) {
        App.setSelectValue?.('#jabatan_instansiId', filterInst);
    }
    App.setSelectValue?.('#jabatan_statusData', 'Y');
    document.querySelector('#modal_jabatan [data-modal-title]').textContent = 'Tambah Jabatan';
    App.openModal('modal_jabatan');
};

window.editJabatan = async (id) => {
    const form = document.getElementById('form_jabatan');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-jabatan-pegawai') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data jabatan');
        return;
    }

    document.getElementById('jabatan_id').value = id;
    document.getElementById('namaJabatan').value = data.response.namaJabatan || '';
    if (document.getElementById('jabatan_instansiId')) {
        App.setSelectValue?.('#jabatan_instansiId', data.response.instansiId ? String(data.response.instansiId) : '');
    }
    App.setSelectValue?.('#jabatan_statusData', data.response.statusData || 'Y');
    document.querySelector('#modal_jabatan [data-modal-title]').textContent = 'Ubah Jabatan';
    App.openModal('modal_jabatan');
};
</script>
