<script>
window.PEKERJAAN_STATUS_OPTIONS = [
    { value: 'todo', label: 'Daftar Tunggu', dot: '#64748B', badge: 'kt-badge-secondary' },
    { value: 'doing', label: 'Sedang Dikerjakan', dot: '#2563EB', badge: 'kt-badge-primary' },
    { value: 'done', label: 'Selesai', dot: '#15803D', badge: 'kt-badge-success' },
    { value: 'pending', label: 'Ditunda', dot: '#D97706', badge: 'kt-badge-warning' },
];

(() => {
    const esc = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    const submitPekerjaanStatus = async (id, nextStatus) => {
        try {
            const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': App.csrfToken(),
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ statusPekerjaan: nextStatus }),
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && (data.code === undefined || data.code < 400)) {
                App.toast('success', data.message || 'Status pekerjaan diperbarui');
                window.pekerjaanTable?.ajax.reload(null, false);
                window.refreshKanbanBoard?.();
                if (window.Livewire) window.Livewire.dispatch('updateData');
                return true;
            }
            App.toast('error', data.message || 'Gagal mengubah status pekerjaan');
            return false;
        } catch {
            App.toast('error', 'Koneksi gagal saat mengubah status pekerjaan');
            return false;
        }
    };

    window.confirmAndUpdatePekerjaanStatus = (id, nextStatus, judul = '') => {
        const opt = window.PEKERJAAN_STATUS_OPTIONS.find((o) => o.value === nextStatus) || {
            label: nextStatus,
            badge: 'kt-badge-primary',
        };

        App.confirmAction({
            title: 'Ubah Status Pekerjaan?',
            messageHtml: `<p>Ubah status <strong class="text-foreground">${esc(judul || 'pekerjaan ini')}</strong> menjadi <span class="kt-badge kt-badge-sm kt-badge-light ${opt.badge}">${esc(opt.label)}</span>?</p>`,
            confirmText: 'Ya, Ubah Status',
            onConfirm: () => submitPekerjaanStatus(id, nextStatus),
        });
    };

    window.openPekerjaanStatusMenu = (triggerEl, id, currentStatus, judul = '') => {
        App.openStatusMenu(triggerEl, window.PEKERJAAN_STATUS_OPTIONS, currentStatus, (nextStatus) => {
            window.confirmAndUpdatePekerjaanStatus(id, nextStatus, judul);
        });
    };
})();
</script>
