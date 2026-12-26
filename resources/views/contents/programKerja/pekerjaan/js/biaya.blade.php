<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_biaya_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('biaya_pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: `{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/update-biaya`,
            method: 'PUT',
            tableSelector: '#table_pekerjaan',
            modalId: 'modal_biaya_pekerjaan',
            onSuccess: () => {
                window.refreshKanbanBoard?.();
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openBiayaPekerjaanModal = (id, currentBiaya = 0) => {
    const f = document.getElementById('form_biaya_pekerjaan');
    App.clearFormErrors(f);
    document.getElementById('biaya_pekerjaan_id').value = id;
    document.getElementById('biayaPekerjaan').value = currentBiaya;
    App.openModal('modal_biaya_pekerjaan');
};
</script>
