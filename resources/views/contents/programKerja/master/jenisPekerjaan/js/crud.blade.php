<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_jenis_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('jenis_pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: id ? `{{ url('master-jenis-pekerjaan') }}/${id}/update` : '{{ route('jenis-pekerjaan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_jenis_pekerjaan',
            modalId: 'modal_jenis_pekerjaan',
        });
    });
});

window.openJenisPekerjaanModal = () => {
    const f = document.getElementById('form_jenis_pekerjaan');
    f.reset();
    App.clearFormErrors(f);
    document.getElementById('jenis_pekerjaan_id').value = '';
    document.querySelector('#modal_jenis_pekerjaan [data-modal-title]').textContent = 'Tambah Jenis Pekerjaan';
    App.openModal('modal_jenis_pekerjaan');
};

window.editJenisPekerjaan = async (id) => {
    const f = document.getElementById('form_jenis_pekerjaan');
    App.clearFormErrors(f);
    const res = await fetch(`{{ url('master-jenis-pekerjaan') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat data');
    document.getElementById('jenis_pekerjaan_id').value = id;
    document.getElementById('namaJenisPekerjaan').value = data.response.namaJenisPekerjaan || '';
    document.querySelector('#modal_jenis_pekerjaan [data-modal-title]').textContent = 'Ubah Jenis Pekerjaan';
    App.openModal('modal_jenis_pekerjaan');
};
</script>
