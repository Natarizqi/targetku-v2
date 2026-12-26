<script>
(() => {
    const PROKER_STATUS_OPTIONS = [
        { value: 'berjalan', label: 'Berjalan', dot: '#2563EB', badge: 'kt-badge-primary' },
        { value: 'pending', label: 'Pending', dot: '#D97706', badge: 'kt-badge-warning' },
        { value: 'selesai', label: 'Selesai', dot: '#15803D', badge: 'kt-badge-success' },
    ];

    const esc = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    const submitProkerStatus = async (id, nextStatus) => {
        try {
            const res = await fetch(`{{ url('program-kerja/semua') }}/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': App.csrfToken(),
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ statusPengerjaan: nextStatus }),
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && (data.code === undefined || data.code < 400)) {
                App.toast('success', data.message || 'Status Program Kerja diperbarui');
                window.semuaProkerTable?.ajax.reload(null, false);
                if (window.Livewire) window.Livewire.dispatch('updateData');
            } else {
                App.toast('error', data.message || 'Gagal mengubah status Program Kerja');
            }
        } catch {
            App.toast('error', 'Koneksi gagal saat mengubah status');
        }
    };

    window.openProkerStatusMenu = (triggerEl, id, currentStatus, prokerName = '') => {
        App.openStatusMenu(triggerEl, PROKER_STATUS_OPTIONS, currentStatus, (nextStatus, opt) => {
            const extraNote = nextStatus === 'selesai'
                ? '<p class="text-xs text-muted-foreground mt-2">Status Selesai memengaruhi progres KPI &amp; Laporan serta mengunci program kerja dari penghapusan.</p>'
                : '';

            App.confirmAction({
                title: 'Ubah Status Program Kerja?',
                messageHtml: `<p>Ubah status <strong class="text-foreground">${esc(prokerName || 'Program Kerja ini')}</strong> menjadi <span class="kt-badge kt-badge-sm kt-badge-light ${opt.badge}">${esc(opt.label)}</span>?</p>${extraNote}`,
                confirmText: 'Ya, Ubah Status',
                onConfirm: () => submitProkerStatus(id, nextStatus),
            });
        });
    };
})();
</script>
