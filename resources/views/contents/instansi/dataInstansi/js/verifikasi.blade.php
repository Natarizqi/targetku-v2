<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_instansi_verifikasi');
    const submitVerif = async (decision) => {
        const id = document.getElementById('verif_instansi_id')?.value;
        if (!id || !form) return;
        document.getElementById('verif_status_reg').value = decision;
        await App.submitAjaxForm(form, {
            url: `{{ url('data-instansi') }}/${id}/update`,
            method: 'PUT',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi_verifikasi',
        });
    };

    document.getElementById('btn_verif_setuju')?.addEventListener('click', () => submitVerif('Setuju'));
    document.getElementById('btn_verif_tolak')?.addEventListener('click', () => {
        App.confirmAction({
            title: 'Tolak Registrasi Instansi?',
            message: 'Akun pendaftar akan ditandai sebagai Ditolak dan tidak dapat masuk ke sistem.',
            confirmText: 'Ya, Tolak',
            onConfirm: () => submitVerif('Ditolak'),
        });
    });
});

window.openVerifikasiInstansiModal = async (id) => {
    const form = document.getElementById('form_instansi_verifikasi');
    form.reset();
    App.clearFormErrors(form);

    const res = await fetch(`{{ url('data-instansi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data pendaftar');
        return;
    }

    const d = data.response;
    document.getElementById('verif_instansi_id').value = d.id;

    const suggestedKode = d.kode_instansi
        || ((d.nama_instansi || 'INS').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 4) || 'INS') + '-' + String(d.id).padStart(2, '0') + '-';
    document.getElementById('verif_kode_instansi').value = suggestedKode;

    const firstPaket = document.querySelector('#verif_paket_id option[value]:not([value=""])')?.value || '';
    App.setSelectValue?.('#verif_paket_id', d.subscribe_id ? String(d.subscribe_id) : firstPaket);

    document.getElementById('verif_instansi_info').innerHTML = `
        <div class="font-semibold text-sm text-foreground">${d.nama_instansi || '-'}</div>
        <div class="text-muted-foreground">Email: <strong class="text-foreground">${d.email || '-'}</strong> &middot; Telp: <strong class="text-foreground">${d.telepon || '-'}</strong></div>
        <div class="text-muted-foreground">Username: <strong class="text-foreground">${d.user?.username || '-'}</strong> &middot; Status Registrasi: <strong class="text-foreground">${d.status_reg || 'Menunggu'}</strong></div>
    `;

    const suratWrap = document.getElementById('verif_surat_wrap');
    const suratLink = document.getElementById('verif_surat_link');
    if (d.surat_download_url) {
        suratLink.setAttribute('href', d.surat_download_url);
        suratWrap.classList.remove('hidden');
        suratWrap.classList.add('flex');
    } else {
        suratWrap.classList.add('hidden');
        suratWrap.classList.remove('flex');
    }

    App.openModal('modal_instansi_verifikasi');
};
</script>
