<script>
window.PEKERJAAN_STATUS_OPTIONS = [
    { value: 'todo', label: 'Daftar Tunggu', dot: '#64748B' },
    { value: 'doing', label: 'Sedang Dikerjakan', dot: '#2563EB' },
    { value: 'done', label: 'Selesai', dot: '#15803D' },
    { value: 'pending', label: 'Ditunda', dot: '#D97706' },
];

window.updatePekerjaanStatusInline = async (id, nextStatus) => {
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

window.openPekerjaanStatusMenu = (triggerEl, id, currentStatus) => {
    App.openStatusMenu(triggerEl, window.PEKERJAAN_STATUS_OPTIONS, currentStatus, (nextStatus) => {
        window.updatePekerjaanStatusInline(id, nextStatus);
    });
};
</script>
