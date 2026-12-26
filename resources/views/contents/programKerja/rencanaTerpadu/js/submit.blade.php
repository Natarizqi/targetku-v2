<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_rencana_terpadu')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.currentTarget;
        await App.submitAjaxForm(form, {
            url: form.action,
            method: 'POST',
            onSuccess: (payload) => {
                const redirectUrl = payload?.response?.redirect_url;
                if (redirectUrl) {
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 550);
                }
            },
        });
    });
});
</script>
