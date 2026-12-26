<script>
document.addEventListener('DOMContentLoaded', () => {
    const formSub = document.getElementById('form_instansi_subscribe');
    formSub?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('sub_instansi_id').value;
        await App.submitAjaxForm(formSub, {
            url: `{{ url('data-instansi') }}/${id}/update`,
            method: 'PUT',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi_subscribe',
        });
    });
});

window.openInstansiSubscribeModal = (id, currentSubId = '') => {
    const formSub = document.getElementById('form_instansi_subscribe');
    App.clearFormErrors(formSub);
    document.getElementById('sub_instansi_id').value = id;
    App.setSelectValue?.('#selectUpdateSubscribe', currentSubId ? String(currentSubId) : '');
    App.openModal('modal_instansi_subscribe');
};
</script>
