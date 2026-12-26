<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_periode_laporan');
    const startInput = document.getElementById('laporan_start_date');
    const endInput = document.getElementById('laporan_end_date');
    const hiddenInput = document.getElementById('filter_tanggal_gabungan');

    const toYmd = (date) => {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };

    const ymdToDmy = (ymd) => {
        const parts = (ymd || '').split('-');
        return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : '';
    };

    const syncHiddenTanggal = () => {
        if (!startInput || !endInput || !hiddenInput) return;
        const s = ymdToDmy(startInput.value);
        const e = ymdToDmy(endInput.value);
        if (s && e) {
            hiddenInput.value = `${s} - ${e}`;
        }
    };

    startInput?.addEventListener('change', syncHiddenTanggal);
    endInput?.addEventListener('change', syncHiddenTanggal);
    form?.addEventListener('submit', syncHiddenTanggal);

    document.querySelectorAll('[data-date-preset]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const now = new Date();
            const year = now.getFullYear();
            const month = now.getMonth();
            let start = now;
            let end = now;

            const preset = btn.dataset.datePreset;
            if (preset === 'month') {
                start = new Date(year, month, 1);
                end = new Date(year, month + 1, 0);
            } else if (preset === 'quarter') {
                const qStartMonth = Math.floor(month / 3) * 3;
                start = new Date(year, qStartMonth, 1);
                end = new Date(year, qStartMonth + 3, 0);
            } else if (preset === 'year') {
                start = new Date(year, 0, 1);
                end = new Date(year, 11, 31);
            }

            if (startInput && endInput) {
                startInput.value = toYmd(start);
                endInput.value = toYmd(end);
                syncHiddenTanggal();
                form?.submit();
            }
        });
    });
});
</script>
