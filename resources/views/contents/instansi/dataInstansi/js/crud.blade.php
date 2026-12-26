<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_instansi');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('instansi_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-instansi') }}/${id}/update` : '{{ route('data-instansi.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi',
        });
    });
});

window.openInstansiModal = () => {
    const form = document.getElementById('form_instansi');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('instansi_id').value = '';
    App.setSelectValue?.('#status', 'Y');
    App.setSelectValue?.('#statusReg', 'Setuju');
    document.getElementById('instansi_akun_fields').classList.remove('hidden');
    document.getElementById('instansi_status_reg_wrap').classList.remove('hidden');
    document.querySelector('#modal_instansi [data-modal-title]').textContent = 'Tambah Instansi';
    App.openModal('modal_instansi');
};

window.editInstansi = async (id) => {
    const form = document.getElementById('form_instansi');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-instansi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data instansi');
        return;
    }

    const d = data.response;
    document.getElementById('instansi_id').value = d.id;
    document.getElementById('namaInstansi').value = d.nama_instansi || '';
    document.getElementById('kodeInstansi').value = d.kode_instansi || '';
    document.getElementById('telepon').value = d.telepon || '';
    document.getElementById('email').value = d.email || '';
    document.getElementById('alamat').value = d.alamat || '';
    App.setSelectValue?.('#status', d.status || 'Y');
    document.getElementById('instansi_akun_fields').classList.add('hidden');
    document.getElementById('instansi_status_reg_wrap').classList.add('hidden');
    document.querySelector('#modal_instansi [data-modal-title]').textContent = 'Ubah Data Instansi';
    App.openModal('modal_instansi');
};
</script>
