<script>
window.eDokumenTempFilename = '';
window.generateEDokumenTempFolder = () => 'edok_' + Math.random().toString(36).slice(2, 12);

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_edokumen');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('edokumen_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('e-dokumen') }}/${id}/update` : '{{ route('e-dokumen.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_edokumen',
            modalId: 'modal_edokumen',
        });
    });
});

window.openEDokumenModal = () => {
    const form = document.getElementById('form_edokumen');
    form.reset();
    App.clearFormErrors(form);
    window.eDokumenTempFilename = '';
    document.getElementById('edokumen_id').value = '';
    document.getElementById('folderLampiran').value = window.generateEDokumenTempFolder();
    const filterInst = document.getElementById('filter_instansi_edokumen')?.value || '';
    if (document.getElementById('edokumen_instansiId')) {
        App.setSelectValue?.('#edokumen_instansiId', filterInst);
    }
    const tempBox = document.getElementById('edokumen_temp_file');
    tempBox?.classList.add('hidden');
    tempBox?.classList.remove('flex');
    document.getElementById('edokumen_existing_wrap')?.classList.add('hidden');
    document.querySelector('#modal_edokumen [data-modal-title]').textContent = 'Tambah E-Dokumen';
    App.openModal('modal_edokumen');
};

window.editEDokumen = async (id) => {
    const form = document.getElementById('form_edokumen');
    form.reset();
    App.clearFormErrors(form);
    window.eDokumenTempFilename = '';
    document.getElementById('folderLampiran').value = window.generateEDokumenTempFolder();
    const tempBox = document.getElementById('edokumen_temp_file');
    tempBox?.classList.add('hidden');
    tempBox?.classList.remove('flex');

    const res = await fetch(`{{ url('e-dokumen') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat E-Dokumen');
        return;
    }

    document.getElementById('edokumen_id').value = id;
    document.getElementById('namaDokumen').value = data.response.namaDokumen || '';
    if (document.getElementById('edokumen_instansiId')) {
        App.setSelectValue?.('#edokumen_instansiId', data.response.instansiId ? String(data.response.instansiId) : '');
    }
    document.getElementById('edokumen_existing_wrap')?.classList.remove('hidden');
    if (window.Livewire) {
        window.Livewire.dispatch('lampiranFile', { idLampiran: id });
    }
    document.querySelector('#modal_edokumen [data-modal-title]').textContent = 'Ubah E-Dokumen';
    App.openModal('modal_edokumen');
};
</script>
