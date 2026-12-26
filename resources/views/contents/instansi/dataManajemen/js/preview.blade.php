<script>
window.previewManajemen = async (id) => {
    const res = await fetch(`{{ url('data-manajemen') }}/${id}/preview`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat detail SDM');
        return;
    }

    const m = data.response;
    const initials = (m.namaLengkap || 'S')
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => w[0] || '')
        .join('')
        .toUpperCase();

    const avatarHtml = m.base64Foto
        ? `<img src="data:image/png;base64,${m.base64Foto}" alt="${m.namaLengkap}" class="size-12 rounded-full object-cover border border-border shrink-0" />`
        : `<div class="size-12 rounded-full bg-accent text-primary font-semibold text-sm flex items-center justify-center shrink-0">${initials}</div>`;

    document.getElementById('preview_manajemen_body').innerHTML = `
        <div class="flex items-center justify-between gap-3 border-b border-border pb-3.5">
            <div class="flex items-center gap-3 min-w-0">
                ${avatarHtml}
                <div class="min-w-0">
                    <div class="font-semibold text-base text-foreground truncate">${m.namaLengkap || '-'}</div>
                    <div class="text-xs text-muted-foreground tabular-nums">${m.noreg || '-'} &middot; ${m.kelamin || '-'}</div>
                </div>
            </div>
            <div class="shrink-0">${m.status || ''}</div>
        </div>
        <div class="grid sm:grid-cols-2 gap-3.5 text-xs">
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Instansi</span>
                <span class="font-medium text-foreground mt-0.5 block">${m.instansiNama || '-'}</span>
            </div>
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Jabatan &amp; Unit Kerja</span>
                <span class="font-medium text-foreground mt-0.5 block">${m.jabatanNama || '-'}</span>
                <span class="text-muted-foreground block">${m.unitKerjaNama || '-'}</span>
            </div>
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Akun Login</span>
                <span class="font-medium text-foreground mt-0.5 block tabular-nums">${m.user?.username || '-'}</span>
                <span class="text-muted-foreground block truncate">${m.user?.email || '-'}</span>
            </div>
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Kontak &amp; Langganan Instansi</span>
                <span class="font-medium text-foreground mt-0.5 block tabular-nums">${m.no_hp || '-'}</span>
                <span class="text-muted-foreground block">${m.paketNama ? `${m.paketNama}${m.expiredLabel ? ` · s/d ${m.expiredLabel}` : ''}` : 'Mengikuti langganan instansi'}</span>
            </div>
        </div>
    `;

    const resetBtn = document.getElementById('btn_preview_reset_akun');
    if (resetBtn) {
        resetBtn.classList.remove('hidden');
        resetBtn.onclick = () => {
            App.closeModal('modal_preview_manajemen');
            window.resetAkunManajemen(m.id, m.namaLengkap || '');
        };
    }

    App.openModal('modal_preview_manajemen');
};

window.resetAkunManajemen = (id, nama = '') => {
    App.confirmAction({
        title: 'Reset Password Akun SDM?',
        message: `Password akun ${nama ? `"${nama}" ` : ''}akan direset ke default (12345678) dan username disinkronkan ke No. Registrasi.`,
        confirmText: 'Ya, Reset Password',
        onConfirm: async () => {
            const res = await fetch('{{ route('data-manajemen.reset') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ id }),
            });
            const data = await res.json();
            App.toast(res.ok ? 'success' : 'error', data.message || 'Status reset akun');
        },
    });
};
</script>
