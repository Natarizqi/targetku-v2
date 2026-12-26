<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_upload_dokumen_pekerjaan')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pekId = document.getElementById('dokumen_pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.dokumen.upload.store', $programKerja->id) }}',
            method: 'POST',
            onSuccess: () => {
                e.target.reset();
                document.getElementById('dokumen_pekerjaan_id').value = pekId;
                window.pekerjaanTable?.ajax.reload(null, false);
                window.refreshKanbanBoard?.();
                if (window.Livewire) {
                    window.Livewire.dispatch('dataPekerjaan', { pekerjaanId: pekId });
                    window.Livewire.dispatch('updateData');
                }
            },
        });
    });
});

window.openDokumenPekerjaanModal = (id, judul = '') => {
    document.getElementById('dokumen_pekerjaan_id').value = id;
    const ctxEl = document.getElementById('dokumen_modal_context');
    const judulEl = document.getElementById('dokumen_modal_judul');
    if (ctxEl && judulEl) {
        if (judul) {
            judulEl.textContent = judul;
            ctxEl.classList.remove('hidden');
        } else {
            ctxEl.classList.add('hidden');
        }
    }
    if (window.Livewire) window.Livewire.dispatch('dataPekerjaan', { pekerjaanId: id });
    App.openModal('modal_dokumen_pekerjaan');
};

window.hapusFilePendukungPekerjaan = async (docId, pekId) => {
    const res = await fetch('{{ route('program-kerja.dokumen.hapus.destroy', $programKerja->id) }}', {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ item: docId }),
    });
    const data = await res.json();
    App.toast(res.ok ? 'success' : 'error', data.message || 'Status hapus dokumen');
    window.pekerjaanTable?.ajax.reload(null, false);
    window.refreshKanbanBoard?.();
    if (window.Livewire) {
        window.Livewire.dispatch('dataPekerjaan', { pekerjaanId: pekId });
        window.Livewire.dispatch('updateData');
    }
};
</script>
