<script>
document.addEventListener('DOMContentLoaded', () => {
    const formAkun = document.getElementById('form_instansi_akun');
    formAkun?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('akun_instansi_id').value;
        await App.submitAjaxForm(formAkun, {
            url: `{{ url('data-instansi') }}/${id}/update/akun-user`,
            method: 'PUT',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi_akun',
        });
    });
});

window.editAkunInstansi = async (id) => {
    const form = document.getElementById('form_instansi_akun');
    form.reset();
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-instansi') }}/${id}/edit/akun-user`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat akun instansi');
        return;
    }

    const r = data.response;
    const inst = r.datainstansi || {};
    document.getElementById('akun_instansi_id').value = id;
    document.getElementById('akun_username').value = r.user?.username || '';

    const subText = inst.expired_label
        ? `${inst.paket_nama || 'Paket Aktif'} · s/d ${inst.expired_label}`
        : `<button type="button" class="text-primary font-medium hover:underline" onclick="App.closeModal('modal_instansi_akun'); openInstansiSubscribeModal(${id}, '')">Belum ada paket — Atur Subscribe</button>`;

    document.getElementById('akun_instansi_info').innerHTML = `
        <div class="flex items-center justify-between gap-2">
            <span class="font-semibold text-foreground">${inst.nama_instansi || '-'}</span>
            ${inst.kode_instansi ? `<span class="kt-badge kt-badge-outline kt-badge-sm tabular-nums">${inst.kode_instansi}</span>` : ''}
        </div>
        <div class="text-muted-foreground">Registrasi: <strong class="text-foreground">${r.statusReg?.text || '-'}</strong> · Subscribe: ${subText}</div>
    `;
    App.openModal('modal_instansi_akun');
};
</script>
