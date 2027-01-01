<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('data_upload_surat');
    const filenameHidden = document.getElementById('filename');
    const uploadStatus = document.getElementById('upload_status');
    const uploadLabel = document.getElementById('upload_filename_label');
    const btnHapus = document.getElementById('btn_hapus_surat');
    const form = document.getElementById('registrasi_form');
    const refreshBtn = document.getElementById('btn_refresh_captcha');
    const refreshIcon = document.getElementById('captcha_refresh_icon');
    const captchaImg = document.getElementById('captcha_image');
    const captchaInput = document.getElementById('captcha_code');

    const refreshCaptcha = async (focusInput = false) => {
        if (!captchaImg) return;
        if (refreshBtn) refreshBtn.disabled = true;
        refreshIcon?.classList.add('animate-spin');
        try {
            const res = await fetch('{{ route('registrasi.captcha') }}', {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });
            const data = await res.json();
            if (data.image) {
                captchaImg.src = data.image;
                if (captchaInput) {
                    captchaInput.value = '';
                    if (focusInput) captchaInput.focus();
                }
            }
        } catch {
            // Silent fallback when offline
        } finally {
            if (refreshBtn) refreshBtn.disabled = false;
            refreshIcon?.classList.remove('animate-spin');
        }
    };

    refreshBtn?.addEventListener('click', () => refreshCaptcha(true));

    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;

        const fd = new FormData();
        fd.append('data_upload_surat', file);

        try {
            const res = await fetch('{{ route('registrasi.upload') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': App.csrfToken(),
                    Accept: 'application/json',
                },
                body: fd,
            });
            const data = await res.json();
            if (res.ok && data?.response?.filename) {
                filenameHidden.value = data.response.filename;
                filenameHidden.dispatchEvent(new Event('change', { bubbles: true }));
                uploadLabel.textContent = file.name;
                uploadStatus.classList.remove('hidden');
                uploadStatus.classList.add('flex');
                App.toast('success', data.message || 'Surat pernyataan berhasil diunggah');
            } else {
                fileInput.value = '';
                App.toast('error', data.message || 'Gagal mengunggah surat pernyataan');
            }
        } catch {
            App.toast('error', 'Koneksi gagal saat mengunggah file');
        }
    });

    btnHapus?.addEventListener('click', async () => {
        const current = filenameHidden.value;
        if (!current) return;

        const res = await fetch('{{ route('registrasi.delete') }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': App.csrfToken(),
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({ filename: current }),
        });

        if (res.ok) {
            filenameHidden.value = '';
            fileInput.value = '';
            uploadStatus.classList.add('hidden');
            uploadStatus.classList.remove('flex');
            App.toast('info', 'File surat pernyataan dihapus');
        } else {
            App.toast('error', 'Gagal menghapus file surat pernyataan');
        }
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(form, {
            url: '{{ route('registrasi.store') }}',
            method: 'POST',
            onSuccess: () => {
                window.location.href = '{{ route('registrasi.verifikasi') }}';
            },
            onError: (payload) => {
                const errs = payload?.errors || payload?.response || {};
                if (errs.captcha_code) {
                    refreshCaptcha(true);
                }
                if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
                    window.grecaptcha.reset();
                }
            },
        });
    });
});
</script>
