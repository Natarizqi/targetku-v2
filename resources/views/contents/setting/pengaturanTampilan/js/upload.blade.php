<script>
    function uploadTampilan(param, input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append(param, input.files[0]);

        fetch("{{ url('setting/pengaturan-tampilan') }}/" + param + "/upload", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': App.csrfToken(),
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200) {
                const img = document.getElementById('preview_' + param);
                const ph = document.getElementById('placeholder_' + param);
                const btn = document.getElementById('btn_hapus_' + param);
                if (res.response && res.response.base64_image) {
                    img.src = 'data:image/png;base64,' + res.response.base64_image;
                    img.classList.remove('hidden');
                    ph.classList.add('hidden');
                    btn.classList.remove('hidden');
                }
                App.toast('success', res.message || 'Gambar berhasil diunggah.');
            } else {
                const msg = res.errors ? Object.values(res.errors)[0][0] : (res.message || 'Gagal mengunggah gambar.');
                App.toast('error', msg);
            }
        })
        .catch(() => App.toast('error', 'Terjadi kesalahan saat mengunggah.'))
        .finally(() => { input.value = ''; });
    }

    function hapusTampilan(param) {
        App.confirmDelete("{{ url('setting/pengaturan-tampilan') }}/" + param + "/delete", {
            title: 'Hapus Gambar Tampilan?',
            message: 'Gambar akan dikembalikan ke tampilan default sistem.',
            onSuccess: function () {
                const img = document.getElementById('preview_' + param);
                const ph = document.getElementById('placeholder_' + param);
                const btn = document.getElementById('btn_hapus_' + param);
                img.src = '';
                img.classList.add('hidden');
                ph.classList.remove('hidden');
                btn.classList.add('hidden');
            }
        });
    }
</script>
