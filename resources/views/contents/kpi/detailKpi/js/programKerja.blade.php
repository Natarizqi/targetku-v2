<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_add_proker_kpi');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(form, {
            url: '{{ route('data-kpi.program-kerja.store', $kpi->id) }}',
            method: 'POST',
            tableSelector: '#table_kpi_proker',
            modalId: 'modal_add_proker_kpi',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openAddProkerKpiModal = () => {
    const form = document.getElementById('form_add_proker_kpi');
    App.clearFormErrors(form);
    App.setSelectValue?.('#select_proker_kpi', '');
    App.openModal('modal_add_proker_kpi');
};

window.detachProkerKpi = (prokerId) => {
    App.confirmDelete(`{{ url('data-kpi') }}/${KPI_ID}/program-kerja/${prokerId}/destroy`, {
        title: 'Lepas Program Kerja dari KPI?',
        tableSelector: '#table_kpi_proker',
        onSuccess: () => {
            if (window.Livewire) window.Livewire.dispatch('updateData');
        },
    });
};
</script>
