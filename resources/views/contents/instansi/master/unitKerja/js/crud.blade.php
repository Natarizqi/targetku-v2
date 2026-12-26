<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_unit_kerja');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('unit_kerja_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('master-unit-kerja') }}/${id}/update` : '{{ route('data-pegawai.unit-kerja.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_unit_kerja',
            modalId: 'modal_unit_kerja',
        });
    });
});

window.openUnitKerjaModal = () => {
    const form = document.getElementById('form_unit_kerja');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('unit_kerja_id').value = '';
    const filterInst = document.getElementById('filter_instansi_unit')?.value || '';
    if (document.getElementById('unit_instansiId')) {
        App.setSelectValue?.('#unit_instansiId', filterInst);
    }
    App.setSelectValue?.('#unit_statusData', 'Y');
    document.querySelector('#modal_unit_kerja [data-modal-title]').textContent = 'Tambah Unit Kerja';
    App.openModal('modal_unit_kerja');
};

window.editUnitKerja = async (id) => {
    const form = document.getElementById('form_unit_kerja');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-unit-kerja') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data unit kerja');
        return;
    }

    document.getElementById('unit_kerja_id').value = id;
    document.getElementById('namaUnitKerja').value = data.response.namaUnitKerja || '';
    if (document.getElementById('unit_instansiId')) {
        App.setSelectValue?.('#unit_instansiId', data.response.instansiId ? String(data.response.instansiId) : '');
    }
    App.setSelectValue?.('#unit_statusData', data.response.statusData || 'Y');
    document.querySelector('#modal_unit_kerja [data-modal-title]').textContent = 'Ubah Unit Kerja';
    App.openModal('modal_unit_kerja');
};
</script>
