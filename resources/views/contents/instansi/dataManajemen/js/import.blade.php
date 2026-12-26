<script>
document.addEventListener('DOMContentLoaded', () => {
    const formImport = document.getElementById('form_import_manajemen');
    formImport?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(formImport, {
            url: '{{ route('data-manajemen.import') }}',
            method: 'POST',
            tableSelector: '#table_manajemen',
            onSuccess: (payload) => {
                if (window.Livewire && payload?.response?.id_user_baru) {
                    window.Livewire.dispatch('importPesertaResult', { id_user_baru: payload.response.id_user_baru });
                }
            },
        });
    });
});
</script>
