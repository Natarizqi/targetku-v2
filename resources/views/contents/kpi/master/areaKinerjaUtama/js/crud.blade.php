<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_aku');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('aku_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('master-area-kinerja-utama') }}/${id}/update` : '{{ route('area-kinerja-utama.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_aku',
            modalId: 'modal_aku',
        });
    });
});

window.openAkuModal = () => {
    const form = document.getElementById('form_aku');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('aku_id').value = '';
    App.setSelectValue?.('#aku_tahun', '{{ date('Y') }}');
    App.setSelectValue?.('#aku_jenisData', 'other');
    if (document.getElementById('aku_instansiId')) App.setSelectValue?.('#aku_instansiId', '');
    document.querySelector('#modal_aku [data-modal-title]').textContent = 'Tambah Area Kinerja Utama';
    App.openModal('modal_aku');
};

window.editAku = async (id) => {
    const form = document.getElementById('form_aku');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-area-kinerja-utama') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }

    document.getElementById('aku_id').value = id;
    document.getElementById('namaAreaKinerjaUtama').value = data.response.namaAreaKinerjaUtama || '';
    if (document.getElementById('aku_instansiId')) {
        App.setSelectValue?.('#aku_instansiId', data.response.instansiId || '');
    }
    App.setSelectValue?.('#aku_tahun', data.response.tahun || '{{ date('Y') }}');
    App.setSelectValue?.('#aku_jenisData', data.response.jenisData || 'other');
    document.querySelector('#modal_aku [data-modal-title]').textContent = 'Ubah Area Kinerja Utama';
    App.openModal('modal_aku');
};
</script>
