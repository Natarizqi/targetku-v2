<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_unit_kerja_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.unit-kerja.store', $programKerja->id) }}',
            method: 'POST',
            tableSelector: '#table_unit_kerja_proker',
            modalId: 'modal_unit_kerja_proker',
            onSuccess: () => { if (window.Livewire) window.Livewire.dispatch('updateData'); },
        });
    });
});

window.openUnitKerjaProkerModal = async () => {
    const form = document.getElementById('form_unit_kerja_proker');
    App.clearFormErrors(form);
    const select = document.getElementById('listUnitKerja');
    select.innerHTML = '<option value="">Pilih Unit Kerja</option>';
    try {
        const res = await fetch('{{ route('data-pegawai.unit-kerja-list.show') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ search: '', page: 1 }),
        });
        const data = await res.json();
        (data?.response?.data || []).forEach((u) => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.nama;
            select.appendChild(opt);
        });
    } catch {}
    App.syncSelect?.(select, true);
    App.setSelectValue?.(select, '');
    App.openModal('modal_unit_kerja_proker');
};
</script>
