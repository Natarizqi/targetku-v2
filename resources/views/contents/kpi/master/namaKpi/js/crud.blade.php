<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_nama_kpi');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('nama_kpi_id').value;
        await App.submitAjaxForm(form, {
            url: id
                ? `{{ url('master-area-kinerja-utama') }}/${AKU_ID}/nama-kpi/${id}/update`
                : '{{ route('area-kinerja-utama.nama-kpi.store', $areaKinerjaUtama->id) }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_nama_kpi',
            modalId: 'modal_nama_kpi',
        });
    });
});

window.openNamaKpiModal = () => {
    const form = document.getElementById('form_nama_kpi');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('nama_kpi_id').value = '';
    document.querySelector('#modal_nama_kpi [data-modal-title]').textContent = 'Tambah Nama KPI';
    App.openModal('modal_nama_kpi');
};

window.editNamaKpi = async (id) => {
    const form = document.getElementById('form_nama_kpi');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-area-kinerja-utama') }}/${AKU_ID}/nama-kpi/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }
    document.getElementById('nama_kpi_id').value = id;
    document.getElementById('namaKpiInput').value = data.response.namaKpi || '';
    document.querySelector('#modal_nama_kpi [data-modal-title]').textContent = 'Ubah Nama KPI';
    App.openModal('modal_nama_kpi');
};
</script>
