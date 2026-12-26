<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_kpi_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('kpi_proker_id').value;
        await App.submitAjaxForm(e.target, {
            url: id
                ? `{{ url('program-kerja') }}/${PROKER_ID}/kpi/${id}/update`
                : '{{ route('program-kerja.kpi.store', $programKerja->id) }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_kpi_proker_tab',
            modalId: 'modal_kpi_proker',
            onSuccess: () => { if (window.Livewire) window.Livewire.dispatch('updateData'); },
        });
    });
});

window.openKpiProkerModal = () => {
    const f = document.getElementById('form_kpi_proker');
    f.reset();
    App.clearFormErrors(f);
    document.getElementById('kpi_proker_id').value = '';
    App.setSelectValue?.('#kp_areaKinerja', '');
    document.querySelector('#modal_kpi_proker [data-modal-title]').textContent = 'Buat KPI Program Kerja';
    App.openModal('modal_kpi_proker');
};

window.editKpiProker = async (id) => {
    const f = document.getElementById('form_kpi_proker');
    App.clearFormErrors(f);
    const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/kpi/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat KPI');
    const k = data.response;
    document.getElementById('kpi_proker_id').value = id;
    App.setSelectValue?.('#kp_areaKinerja', k.areaKinerja || '');
    document.getElementById('kp_namaKpi').value = k.namaKpi || '';
    App.setSelectValue?.('#kp_pembanding', k.pembandingKpi || 1);
    document.getElementById('kp_target').value = k.targetKpi ?? '';
    App.setSelectValue?.('#kp_unit', k.unitPengukuran || 1);
    document.getElementById('kp_bobot').value = k.bobotKpi ?? '';
    document.querySelector('#modal_kpi_proker [data-modal-title]').textContent = 'Ubah KPI Program Kerja';
    App.openModal('modal_kpi_proker');
};
</script>
