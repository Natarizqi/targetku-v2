<script>
document.addEventListener('DOMContentLoaded', () => {
    const formSub = document.getElementById('form_subscribe_manajemen');
    formSub?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('sub_manajemen_id').value;
        await App.submitAjaxForm(formSub, {
            url: `{{ url('data-manajemen') }}/${id}/update-subscribe`,
            method: 'PUT',
            tableSelector: '#table_manajemen',
            modalId: 'modal_subscribe_manajemen',
        });
    });
});

window.openSubscribeManajemenModal = (id, currentId = '') => {
    const formSub = document.getElementById('form_subscribe_manajemen');
    App.clearFormErrors(formSub);
    document.getElementById('sub_manajemen_id').value = id;
    App.setSelectValue?.('#selectUpdateSubscribeManajemen', currentId ? String(currentId) : '');
    App.openModal('modal_subscribe_manajemen');
};
</script>
