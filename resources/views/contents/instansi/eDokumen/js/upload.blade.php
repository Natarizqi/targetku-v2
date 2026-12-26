<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('upload_edokumen_file')?.addEventListener('change', async (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('lampiran-file', file);
        fd.append('folderLampiran', document.getElementById('folderLampiran').value);

        const res = await fetch('{{ route('e-dokumen.lampiran-file.store') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), Accept: 'application/json' },
            body: fd,
        });
        const data = await res.json();
        if (res.ok && data?.response?.filename) {
            window.eDokumenTempFilename = data.response.filename;
            document.getElementById('edokumen_temp_name').textContent = file.name;
            const box = document.getElementById('edokumen_temp_file');
            box.classList.remove('hidden');
            box.classList.add('flex');
            App.toast('success', data.message || 'Lampiran berhasil diunggah');
        } else {
            App.toast('error', data.message || 'Gagal mengunggah lampiran');
        }
    });

    document.getElementById('btn_hapus_temp_edokumen')?.addEventListener('click', async () => {
        if (!window.eDokumenTempFilename) return;
        await fetch('{{ route('e-dokumen.lampiran-file.destroy') }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                filename: window.eDokumenTempFilename,
                folderLampiran: document.getElementById('folderLampiran').value,
            }),
        });
        window.eDokumenTempFilename = '';
        document.getElementById('upload_edokumen_file').value = '';
        const box = document.getElementById('edokumen_temp_file');
        box?.classList.add('hidden');
        box?.classList.remove('flex');
    });
});

window.hapusLampiranEDokumenMain = (filename, docId) => {
    App.confirmDelete(`{{ url('e-dokumen') }}/${encodeURIComponent(filename)}/lampiran-file`, {
        title: 'Hapus file lampiran ini?',
        tableSelector: '#table_edokumen',
        onSuccess: () => {
            if (window.Livewire) window.Livewire.dispatch('lampiranFile', { idLampiran: docId });
        },
    });
};
</script>
