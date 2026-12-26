<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_setting_profil');
    if (!form) return;

    const fotoHidden = document.getElementById('profil_foto');
    const fileInput = document.getElementById('upload_foto_profil');
    const btnHapus = document.getElementById('btn_hapus_foto_profil');
    const previewImg = document.getElementById('profil_avatar_img');
    const previewFallback = document.getElementById('profil_avatar_fallback');

    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;

        // Instant local preview
        if (previewImg) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('hidden');
                previewFallback?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }

        const fd = new FormData();
        fd.append('file', file);
        const res = await fetch('{{ route('setting-profil.upload') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), Accept: 'application/json' },
            body: fd,
        });
        const data = await res.json();
        if (res.ok && data?.response?.filename) {
            if (fotoHidden) fotoHidden.value = data.response.filename;
            btnHapus?.classList.remove('hidden');
            App.toast('success', data.message || 'Foto berhasil diunggah');
        } else {
            App.toast('error', data.message || 'Gagal mengunggah foto');
        }
    });

    btnHapus?.addEventListener('click', async () => {
        await fetch('{{ route('setting-profil.delete') }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ foto: fotoHidden?.value || '' }),
        });
        if (fotoHidden) fotoHidden.value = '';
        if (fileInput) fileInput.value = '';
        if (previewImg) {
            previewImg.src = '';
            previewImg.classList.add('hidden');
        }
        previewFallback?.classList.remove('hidden');
        btnHapus.classList.add('hidden');
        App.toast('info', 'Foto profil dihapus');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(form, {
            url: '{{ route('setting-profil.update') }}',
            method: 'POST',
        });
    });
});
</script>
