<script>
const loadLeaderOptions = async (instansiId = '', selectedLeaderId = '') => {
    const select = document.getElementById('leaderProgramKerja');
    select.innerHTML = '<option value="">Pilih Leader</option>';
    try {
        const res = await fetch('{{ route('program-kerja.semua.pilihan-leader') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ instansiId, search: '' }),
        });
        const data = await res.json();
        const items = Array.isArray(data.response) ? data.response : (data.response?.data || []);
        items.forEach((u) => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.nama_lengkap || u.name || u.text;
            if (String(selectedLeaderId) === String(u.id)) opt.selected = true;
            select.appendChild(opt);
        });
    } catch {}
    App.syncSelect?.(select, true);
    App.setSelectValue?.(select, selectedLeaderId ? String(selectedLeaderId) : '');
};

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('proker_instansiId')?.addEventListener('change', (e) => {
        loadLeaderOptions(e.target.value, '');
    });

    document.getElementById('form_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('proker_id').value;
        await App.submitAjaxForm(e.target, {
            url: id ? `{{ url('program-kerja/semua') }}/${id}/update` : '{{ route('program-kerja.semua.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_semua_proker',
            modalId: 'modal_proker',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openProkerModal = async () => {
    const f = document.getElementById('form_proker');
    f.reset();
    App.clearFormErrors(f);
    document.getElementById('proker_id').value = '';
    const activeInstansi = document.getElementById('filter_proker_instansi')?.value || '';
    if (document.getElementById('proker_instansiId')) {
        App.setSelectValue?.('#proker_instansiId', activeInstansi);
    }
    App.setSelectValue?.('#statusProgramKerja', 'aktif');
    App.setSelectValue?.('#statusPengerjaan', 'berjalan');
    document.querySelector('#modal_proker [data-modal-title]').textContent = 'Tambah Program Kerja';
    await loadLeaderOptions(activeInstansi, '');
    App.openModal('modal_proker');
};

window.editProker = async (id) => {
    const f = document.getElementById('form_proker');
    App.clearFormErrors(f);
    const res = await fetch(`{{ url('program-kerja/semua') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat program kerja');
    const p = data.response;
    document.getElementById('proker_id').value = id;
    if (document.getElementById('proker_instansiId')) {
        App.setSelectValue?.('#proker_instansiId', p.instansiId || '');
    }
    await loadLeaderOptions(p.instansiId || '', p.leaderId || '');
    document.getElementById('namaProgramKerja').value = p.namaProgramKerja || '';
    document.getElementById('proker_deskripsi').value = p.deskripsi || '';
    document.getElementById('mulaiProgramKerja').value = (p.mulaiProgramKerja || '').slice(0, 10);
    document.getElementById('batasWaktu').value = (p.batasWaktu || '').slice(0, 10);
    document.getElementById('biayaProgramKerja').value = p.totalBiaya ?? 0;
    App.setSelectValue?.('#statusProgramKerja', p.statusProgramKerja || 'aktif');
    App.setSelectValue?.('#statusPengerjaan', p.statusPengerjaan || 'berjalan');
    document.querySelector('#modal_proker [data-modal-title]').textContent = 'Ubah Program Kerja';
    App.openModal('modal_proker');
};
</script>
