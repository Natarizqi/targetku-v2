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
        App.openModal('modal_instansi_subscribe');
    };
})();
</script>
