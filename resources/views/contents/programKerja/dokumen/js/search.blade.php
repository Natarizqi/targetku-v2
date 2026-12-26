<script>
document.addEventListener('DOMContentLoaded', () => {
    let timer = null;
    document.getElementById('search_dokumen_proker')?.addEventListener('input', (e) => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            if (window.Livewire) window.Livewire.dispatch('cariData', { term: e.target.value });
        }, 300);
    });
});
</script>
