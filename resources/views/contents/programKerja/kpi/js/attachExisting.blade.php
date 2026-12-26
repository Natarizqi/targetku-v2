<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_attach_existing_kpi');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const kpiId = document.getElementById('existing_kpi_select')?.value;
        if (!kpiId) {
            App.showFormErrors(form, { existingKpiId: ['Pilih KPI terlebih dahulu'] });
            return;
        }
        await App.submitAjaxForm(form, {
            url: `{{ url('data-kpi') }}/${kpiId}/program-kerja/store`,
            method: 'POST',
            tableSelector: '#table_kpi_proker_tab',
            modalId: 'modal_attach_existing_kpi',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openAttachExistingKpiModal = () => {
    const form = document.getElementById('form_attach_existing_kpi');
    App.clearFormErrors(form);
    App.setSelectValue?.('#existing_kpi_select', '');
    App.openModal('modal_attach_existing_kpi');
};
</script>
