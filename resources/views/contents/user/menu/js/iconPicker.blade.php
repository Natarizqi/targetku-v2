<script>
window.syncMenuIconPreview = (iconClass = '') => {
    const previewEl = document.getElementById('icon_preview_el');
    if (!previewEl) return;
    const cleaned = (iconClass || '').trim();
    previewEl.className = cleaned ? `${cleaned} text-lg` : 'ki-filled ki-element-11 text-lg text-muted-foreground';

    document.querySelectorAll('[data-quick-icon]').forEach((btn) => {
        const active = btn.dataset.quickIcon === cleaned;
        btn.classList.toggle('border-primary', active);
        btn.classList.toggle('bg-primary/10', active);
        btn.classList.toggle('text-primary', active);
    });
};

document.addEventListener('DOMContentLoaded', () => {
    const iconInput = document.getElementById('iconMenu');
    if (iconInput) {
        iconInput.addEventListener('input', (e) => {
            window.syncMenuIconPreview(e.target.value);
        });
    }

    document.querySelectorAll('[data-quick-icon]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!iconInput) return;
            iconInput.value = btn.dataset.quickIcon || '';
            window.syncMenuIconPreview(iconInput.value);
        });
    });
});
</script>
