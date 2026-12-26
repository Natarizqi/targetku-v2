<script>
window.openAnggotaPekerjaanModal = async (pekerjaanId) => {
    const form = document.getElementById('form_anggota_pekerjaan');
    const select = document.getElementById('anggota_pekerjaan_select');
    const judulEl = document.getElementById('anggota_modal_judul');
    const leaderEl = document.getElementById('anggota_modal_leader');

    form.action = `{{ url('program-kerja') }}/${PROKER_ID}/anggota-pekerjaan/${pekerjaanId}/store`;
    judulEl.textContent = 'Memuat...';
    leaderEl.textContent = '-';
    select.innerHTML = '';
    App.setSelectValue(select, []);

    App.openModal('modal_anggota_pekerjaan');

    try {
        const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/anggota-pekerjaan/${pekerjaanId}/show`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await res.json();
        const data = json.response || {};

        judulEl.textContent = data.pekerjaan?.judul || '-';
        leaderEl.textContent = data.leaderPekerjaan?.nama_lengkap || '-';

        const instansiMembers = Array.isArray(data.anggotaInstansi) ? data.anggotaInstansi : [];
        const currentMembers = Array.isArray(data.anggotaPekerjaan) ? data.anggotaPekerjaan : [];
        const allUnique = Array.from(new Set([...instansiMembers, ...currentMembers]));

        select.innerHTML = '';
        allUnique.forEach((nama) => {
            const opt = document.createElement('option');
            opt.value = nama;
            opt.textContent = nama;
            select.appendChild(opt);
        });

        App.setSelectValue(select, currentMembers);
    } catch {
        App.toast('error', 'Gagal memuat data anggota pekerjaan');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_anggota_pekerjaan')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.currentTarget;
        await App.submitAjaxForm(form, {
            url: form.action,
            method: 'POST',
            modalId: 'modal_anggota_pekerjaan',
            onSuccess: () => {
                window.pekerjaanTable?.ajax.reload(null, false);
                window.refreshKanbanBoard?.();
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});
</script>
