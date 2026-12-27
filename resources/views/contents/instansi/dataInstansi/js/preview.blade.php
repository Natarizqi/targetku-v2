<script>
window.previewInstansi = async (id) => {
    const res = await fetch(`{{ url('data-instansi') }}/${id}/preview`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat detail instansi');
        return;
    }

    const d = data.response;
    const initials = (d.namaInstansi || 'I')
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => w[0] || '')
        .join('')
        .toUpperCase();

    const avatarHtml = d.base64Logo
        ? `<img src="data:image/png;base64,${d.base64Logo}" alt="${d.namaInstansi}" class="size-12 rounded-full object-cover border border-border shrink-0" />`
        : `<div class="size-12 rounded-full bg-accent text-primary font-semibold text-sm flex items-center justify-center shrink-0">${initials}</div>`;

    const subscribeText = d.paketNama
        ? `${d.paketNama}${d.expiredLabel ? ` · s/d ${d.expiredLabel}` : ''}`
        : (d.expiredLabel ? `Aktif s/d ${d.expiredLabel}` : 'Belum ada paket aktif');

    const subscribeStatus = d.isExpired
        ? '<span class="text-destructive font-medium">Masa aktif berakhir</span>'
        : (d.expiredLabel ? '<span class="text-success font-medium">Langganan aktif</span>' : '<span class="text-muted-foreground">Belum diaktifkan</span>');

    const suratHtml = d.suratDownloadUrl
        ? `<a href="${d.suratDownloadUrl}" class="inline-flex items-center gap-1 text-primary hover:underline font-medium mt-1"><i class="ki-filled ki-file-down text-xs"></i> Unduh Surat Pernyataan</a>`
        : '';

    document.getElementById('preview_instansi_body').innerHTML = `
        <div class="flex items-center justify-between gap-3 border-b border-border pb-3.5">
            <div class="flex items-center gap-3 min-w-0">
                ${avatarHtml}
                <div class="min-w-0">
                    <div class="font-semibold text-base text-foreground truncate">${d.namaInstansi || '-'}</div>
                    <div class="text-xs text-muted-foreground tabular-nums">${d.kodeInstansi || '-'}</div>
                </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                ${d.statusRegBadge || ''}
                ${d.statusBadge || ''}
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-3.5 text-xs">
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Kontak &amp; Alamat</span>
                <span class="font-medium text-foreground mt-0.5 block truncate">${d.email || '-'}</span>
                <span class="text-muted-foreground block tabular-nums">${d.telepon || '-'}</span>
                <span class="text-muted-foreground block mt-1 leading-relaxed">${d.alamat || '-'}</span>
                ${suratHtml}
            </div>
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Akun Login Instansi</span>
                <span class="font-medium text-foreground mt-0.5 block tabular-nums">${d.user?.username || 'Belum ada akun'}</span>
                <span class="text-muted-foreground block truncate">${d.user?.email || '-'}</span>
                <span class="block mt-1 ${d.user?.is_aktif === 'aktif' ? 'text-success font-medium' : 'text-amber-600 dark:text-amber-400 font-medium'}">
                    ${d.user ? (d.user.is_aktif === 'aktif' ? 'Akun aktif' : 'Akun nonaktif') : 'Perlu setup akun'}
                </span>
            </div>
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Langganan (Subscribe)</span>
                <span class="font-medium text-foreground mt-0.5 block">${subscribeText}</span>
                <span class="block mt-1">${subscribeStatus}</span>
            </div>
            <div class="rounded-lg border border-border bg-muted/20 p-3">
                <span class="text-muted-foreground block">Ringkasan Data Instansi</span>
                <div class="mt-1 flex flex-col gap-0.5 text-foreground">
                    <span>Manajemen / SDM: <strong class="tabular-nums">${d.manajemenCount ?? 0}</strong></span>
                    <span>Karyawan / Anggota: <strong class="tabular-nums">${d.karyawanCount ?? 0}</strong></span>
                    <span>Program Kerja: <strong class="tabular-nums">${d.programKerjaCount ?? 0}</strong></span>
                </div>
            </div>
        </div>
    `;

    const akunBtn = document.getElementById('btn_preview_instansi_akun');
    if (akunBtn) {
        if (d.statusReg !== 'Menunggu' && d.statusReg !== 'Ditolak') {
            akunBtn.classList.remove('hidden');
            akunBtn.onclick = () => {
                App.closeModal('modal_preview_instansi');
                window.editAkunInstansi(d.id);
            };
        } else {
            akunBtn.classList.add('hidden');
        }
    }

    App.openModal('modal_preview_instansi');
};
</script>
