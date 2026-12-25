<script>
document.addEventListener('DOMContentLoaded', () => {
    const formRole = document.getElementById('form_user_role');
    formRole.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('role_user_id').value;
        await App.submitAjaxForm(formRole, {
            url: `{{ url('user') }}/${id}/role`,
            method: 'POST',
            tableSelector: '#table_users',
            modalId: 'modal_user_role',
        });
    });
});

window.openUserRoleModal = (id, roleIds = []) => {
    const form = document.getElementById('form_user_role');
    App.clearFormErrors(form);
    document.getElementById('role_user_id').value = id;
    App.setSelectValue(document.getElementById('user_role_select'), roleIds);
    App.openModal('modal_user_role');
};
</script>
