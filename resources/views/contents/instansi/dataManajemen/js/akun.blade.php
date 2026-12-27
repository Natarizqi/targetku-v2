<script>
document.addEventListener('DOMContentLoaded', () => {
    const formAkun = document.getElementById('form_manajemen_akun');
    formAkun?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('akun_manajemen_id').value;
        await App.submitAjaxForm(formAkun, {
            url: `{{ url('data-manajemen') }}/${id}/update/akun-user`,
            method: 'PUT',
            tableSelector: '#table_manajemen',
            modalId: 'modal_manajemen_akun',
        });
    });

    const resetBtn = document.getElementById('btn_akun_manajemen_reset');
    resetBtn?.addEventListener('click', () => {
        const id = document.getElementById('akun_manajemen_id').value;
        const nama = document.getElementById('akun_manajemen_nama').value;
        if (!id) return;
        App.closeModal('modal_manajemen_akun');
        window.resetAkunManajemen(id, nama);
    });
});

window.editAkunManajemen = async (id) => {
    const form = document.getElementById('form_manajemen_akun');
    form.reset();
    App.clearFormErrors(form);

    const res = await fetch(`{{ url('data-manajemen') }}/${id}/edit/akun-user`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat akun SDM');
        return;
    }

    const r = data.response;
    const m = r.manajemen || {};
    document.getElementById('akun_manajemen_id').value = id;
    document.getElementById('akun_manajemen_nama').value = m.nama_lengkap || '';
    document.getElementById('akun_manajemen_username').value = r.user?.username || m.noreg || '';

    const passInput = document.getElementById('akun_manajemen_password');
    if (passInput) {
        passInput.placeholder = r.user
            ? 'Kosongkan jika tidak ingin mengubah password'
            : 'Wajib diisi minimal 8 karakter untuk akun baru';
    }

    const resetBtn = document.getElementById('btn_akun_manajemen_reset');
    if (resetBtn) {
        resetBtn.classList.toggle('hidden', !r.user);
    }

    const akunBadge = r.user
        ? `<span class="text-success font-medium">Akun aktif (${r.user.username})</span>`
        : `<span class="text-amber-600 dark:text-amber-400 font-medium">Belum memiliki akun login — isi No. Register &amp; password untuk membuat baru</span>`;

    document.getElementById('akun_manajemen_info').innerHTML = `
        <div class="flex items-center justify-between gap-2">
            <span class="font-semibold text-foreground">${m.nama_lengkap || '-'}</span>
            ${m.noreg ? `<span class="kt-badge kt-badge-outline kt-badge-sm tabular-nums">${m.noreg}</span>` : ''}
        </div>
        <div class="text-muted-foreground">${m.instansi_nama || '-'} · ${m.jabatan || '-'}</div>
        <div class="text-xs">${akunBadge}</div>
    `;
    App.openModal('modal_manajemen_akun');
};
</script>
