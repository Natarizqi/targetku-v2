<script>
(() => {
    const PROKER_STATUS_OPTIONS = [
        { value: 'berjalan', label: 'Berjalan', dot: '#2563EB' },
        { value: 'pending', label: 'Pending', dot: '#D97706' },
        { value: 'selesai', label: 'Selesai', dot: '#15803D' },
    ];

    let pendingProkerStatusId = null;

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

    document.addEventListener('DOMContentLoaded', () => {
        const confirmBtn = document.getElementById('btn_confirm_proker_selesai');
        confirmBtn?.addEventListener('click', async () => {
            if (!pendingProkerStatusId) return;
            const id = pendingProkerStatusId;
            pendingProkerStatusId = null;
            confirmBtn.disabled = true;
            await submitProkerStatus(id, 'selesai');
            confirmBtn.disabled = false;
            App.closeModal('modal_confirm_proker_selesai');
        });
    });

    window.openProkerStatusMenu = (triggerEl, id, currentStatus, prokerName = '') => {
        App.openStatusMenu(triggerEl, PROKER_STATUS_OPTIONS, currentStatus, (nextStatus) => {
            if (nextStatus === 'selesai') {
                pendingProkerStatusId = id;
                const nameEl = document.getElementById('confirm_proker_name');
                if (nameEl) nameEl.textContent = prokerName || 'Program Kerja ini';
                App.openModal('modal_confirm_proker_selesai');
                return;
            }
            submitProkerStatus(id, nextStatus);
        });
    };
})();
</script>
