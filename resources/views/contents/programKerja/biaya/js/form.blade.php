<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_biaya_proker')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.biaya.store', $programKerja->id) }}',
            method: 'POST',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});
</script>
