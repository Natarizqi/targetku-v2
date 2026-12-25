<script>
document.addEventListener('DOMContentLoaded', () => {
    const formPw = document.getElementById('form_user_password');
    formPw.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('pw_user_id').value;
        await App.submitAjaxForm(formPw, {
            url: `{{ url('user') }}/${id}/ganti-password`,
            method: 'PUT',
            modalId: 'modal_user_password',
        });
    });
});

window.openUserPasswordModal = (id) => {
    const form = document.getElementById('form_user_password');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('pw_user_id').value = id;
    App.openModal('modal_user_password');
};
</script>
