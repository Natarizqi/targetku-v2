<script>
(() => {
    const PAKET_DAYS = @json($paketSubscribe->pluck('lama_masa_subscribe', 'id'));
    let currentExpiredIso = '';

    const updateExpiryPreview = () => {
        const select = document.getElementById('selectUpdateSubscribe');
        const modeSelect = document.getElementById('subscribeMode');
        const box = document.getElementById('sub_preview_expiry');
        const valEl = document.getElementById('sub_preview_expiry_val');
        if (!select || !box || !valEl) return;

        const days = parseInt(PAKET_DAYS[select.value] || '0', 10);
        if (!select.value || !days) {
            box.classList.add('hidden');
            box.classList.remove('flex');
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let base = new Date(today);
        if (modeSelect?.value === 'extend' && currentExpiredIso) {
            const cur = new Date(currentExpiredIso + 'T00:00:00');
            if (!Number.isNaN(cur.getTime()) && cur > today) {
                base = cur;
            }
        }
        base.setDate(base.getDate() + days);

        valEl.textContent = base.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        box.classList.remove('hidden');
        box.classList.add('flex');
    };

    const loadSubscribeLogs = async (id) => {
        const tbody = document.getElementById('sub_logs_tbody');
        const countEl = document.getElementById('sub_logs_count');
        if (!tbody) return;
        tbody.innerHTML = '<tr><td colspan="4" class="px-3 py-4 text-center text-muted-foreground">Memuat riwayat...</td></tr>';
        if (countEl) countEl.textContent = '';

        try {
            const res = await fetch(`{{ url('data-instansi') }}/${id}/riwayat-subscribe`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();
            const logs = data?.response?.logs || [];

            if (countEl) countEl.textContent = `${logs.length} catatan`;

            if (!logs.length) {
                tbody.innerHTML = '<tr><td colspan="4" class="px-3 py-4 text-center text-muted-foreground">Belum ada riwayat subscribe tercatat.</td></tr>';
                return;
            }

            tbody.innerHTML = logs.map((log) => `
                <tr class="hover:bg-accent/30">
                    <td class="px-3 py-2 whitespace-nowrap tabular-nums text-muted-foreground">${log.created_at}</td>
                    <td class="px-3 py-2">
                        <div class="font-medium text-foreground">${log.nama_paket} <span class="text-muted-foreground font-normal">(+${log.lama_hari} hr)</span></div>
                        <div class="mt-0.5">${log.mode_badge}</div>
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap tabular-nums">
                        <span class="text-muted-foreground">${log.expired_sebelum || 'Baru'}</span>
                        <span class="mx-1 text-muted-foreground">&rarr;</span>
                        <strong class="font-semibold text-foreground">${log.expired_sesudah}</strong>
                    </td>
                    <td class="px-3 py-2">
                        <div class="font-medium text-foreground">${log.creator_name}</div>
                        ${log.catatan ? `<div class="text-[11px] text-muted-foreground">${log.catatan}</div>` : ''}
                    </td>
                </tr>
            `).join('');
        } catch {
            tbody.innerHTML = '<tr><td colspan="4" class="px-3 py-4 text-center text-destructive">Gagal memuat riwayat subscribe.</td></tr>';
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const formSub = document.getElementById('form_instansi_subscribe');
        formSub?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('sub_instansi_id').value;
            await App.submitAjaxForm(formSub, {
                url: `{{ url('data-instansi') }}/${id}/update`,
                method: 'PUT',
                tableSelector: '#table_instansi',
                modalId: 'modal_instansi_subscribe',
            });
        });

        document.getElementById('selectUpdateSubscribe')?.addEventListener('change', updateExpiryPreview);
        document.getElementById('subscribeMode')?.addEventListener('change', updateExpiryPreview);
    });

    window.openInstansiSubscribeModal = (id, currentSubId = '', namaInstansi = '', expiredIso = '', expiredLabel = '') => {
        const formSub = document.getElementById('form_instansi_subscribe');
        App.clearFormErrors(formSub);
        currentExpiredIso = expiredIso || '';
        document.getElementById('sub_instansi_id').value = id;
        const catatanEl = document.getElementById('subscribeCatatan');
        if (catatanEl) catatanEl.value = '';

        const summaryEl = document.getElementById('sub_instansi_summary');
        if (summaryEl) {
            summaryEl.innerHTML = `
                <div class="font-semibold text-foreground">${namaInstansi || 'Instansi'}</div>
                <div class="text-muted-foreground">Masa aktif saat ini: <strong class="text-foreground">${expiredLabel || 'Belum diatur'}</strong></div>
            `;
        }

        App.setSelectValue?.('#selectUpdateSubscribe', currentSubId ? String(currentSubId) : '');
        App.setSelectValue?.('#subscribeMode', 'extend');
        updateExpiryPreview();
        loadSubscribeLogs(id);
        App.openModal('modal_instansi_subscribe');
    };
})();
</script>
