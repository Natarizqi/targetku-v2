<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_data_kpi');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('data_kpi_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-kpi') }}/${id}/update` : '{{ route('data-kpi.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_data_kpi',
            modalId: 'modal_data_kpi',
            onSuccess: () => window.syncRangkumanKpi?.(),
        });
    });
});

window.openKpiModal = () => {
    const form = document.getElementById('form_data_kpi');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('data_kpi_id').value = '';
    const activeTahun = document.getElementById('filter_kpi_tahun')?.value || '{{ date('Y') }}';
    const activeArea = document.getElementById('filter_kpi_area')?.value || '';
    const activeInstansi = document.getElementById('filter_kpi_instansi')?.value || '';
    App.setSelectValue?.('#kpi_tahun', activeTahun);
    App.setSelectValue?.('#kpi_areaKinerja', activeArea);
    if (document.getElementById('kpi_instansiId')) {
        App.setSelectValue?.('#kpi_instansiId', activeInstansi);
    }
    document.querySelector('#modal_data_kpi [data-modal-title]').textContent = 'Tambah Data KPI';
    App.openModal('modal_data_kpi');
};

window.editDataKpi = async (id) => {
    const form = document.getElementById('form_data_kpi');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-kpi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data KPI');
        return;
    }

    const k = data.response;
    document.getElementById('data_kpi_id').value = id;
    if (document.getElementById('kpi_instansiId')) {
        App.setSelectValue?.('#kpi_instansiId', k.instansiId || '');
    }
    App.setSelectValue?.('#kpi_areaKinerja', k.areaKinerja || '');
    document.getElementById('kpi_namaKpi').value = k.namaKpi || '';
    App.setSelectValue?.('#kpi_pembanding', k.pembandingKpi || 1);
    document.getElementById('kpi_target').value = k.targetKpi ?? '';
    App.setSelectValue?.('#kpi_unit', k.unitPengukuran || 1);
    document.getElementById('kpi_bobot').value = k.bobotKpi ?? '';
    App.setSelectValue?.('#kpi_tahun', k.tahunKpi || '{{ date('Y') }}');
    document.querySelector('#modal_data_kpi [data-modal-title]').textContent = 'Ubah Data KPI';
    App.openModal('modal_data_kpi');
};
</script>
