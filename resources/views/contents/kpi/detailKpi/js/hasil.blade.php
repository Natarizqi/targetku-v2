<script>
(() => {
    const KPI_TARGET = {{ (float) ($kpi->target ?? 0) }};
    const KPI_BOBOT = {{ (float) ($kpi->bobot ?? 0) }};
    const KPI_PEMBANDING = '{{ $kpi->pembanding_kpi ?? '>=' }}';

    const computeSuggestedSkor = (realisasi) => {
        const r = Number(realisasi);
        if (!Number.isFinite(r) || KPI_TARGET <= 0) return null;
        let ratio = 0;
        if (KPI_PEMBANDING === '<' || KPI_PEMBANDING === '<=') {
            ratio = r <= 0 ? 100 : (KPI_TARGET / r) * 100;
        } else {
            ratio = (r / KPI_TARGET) * 100;
        }
        return Math.min(100, Math.max(0, Math.round(ratio)));
    };

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('form_hasil_kpi');
        const realisasiInput = document.getElementById('realisasiKpi');
        const skorInput = document.getElementById('skorKpi');
        const btnApply = document.getElementById('btn_apply_suggested_skor');
        const suggestedValEl = document.getElementById('suggested_skor_val');
        const previewSkorAkhirEl = document.getElementById('preview_skor_akhir');

        const updatePreviewSkorAkhir = () => {
            if (!previewSkorAkhirEl || !skorInput) return;
            const raw = skorInput.value.trim();
            const skor = Number(raw);
            if (raw === '' || !Number.isFinite(skor)) {
                previewSkorAkhirEl.textContent = '—';
                return;
            }
            const skorAkhir = ((skor * KPI_BOBOT) / 100).toFixed(1).replace('.', ',');
            previewSkorAkhirEl.textContent = `${skorAkhir} / ${KPI_BOBOT}`;
        };

        const updateSuggestion = () => {
            if (!realisasiInput || !btnApply || !suggestedValEl) return;
            const raw = realisasiInput.value.trim();
            if (raw === '') {
                btnApply.classList.add('hidden');
                return;
            }
            const suggested = computeSuggestedSkor(raw);
            if (suggested === null) {
                btnApply.classList.add('hidden');
                return;
            }
            suggestedValEl.textContent = String(suggested);
            btnApply.classList.remove('hidden');
            if (skorInput && skorInput.value.trim() === '') {
                skorInput.value = String(suggested);
            }
            updatePreviewSkorAkhir();
        };

        realisasiInput?.addEventListener('input', updateSuggestion);
        skorInput?.addEventListener('input', updatePreviewSkorAkhir);
        btnApply?.addEventListener('click', () => {
            if (skorInput && suggestedValEl) {
                skorInput.value = suggestedValEl.textContent;
                skorInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            await App.submitAjaxForm(form, {
                url: '{{ route('data-kpi.detail.update', $kpi->id) }}',
                method: 'PUT',
                modalId: 'modal_hasil_kpi',
                onSuccess: () => {
                    if (window.Livewire) window.Livewire.dispatch('updateData');
                },
            });
        });
    });

    window.openHasilKpiModal = async () => {
        const form = document.getElementById('form_hasil_kpi');
        App.clearFormErrors(form);
        const res = await fetch('{{ route('data-kpi.detail.edit', $kpi->id) }}', { headers: { Accept: 'application/json' } });
        const data = await res.json();
        if (res.ok && data.response) {
            document.getElementById('realisasiKpi').value = data.response.realisasiKpi ?? '';
            document.getElementById('skorKpi').value = data.response.skorKpi ?? '';
            document.getElementById('realisasiKpi').dispatchEvent(new Event('input'));
            document.getElementById('skorKpi').dispatchEvent(new Event('input'));
        }
        App.openModal('modal_hasil_kpi');
    };
})();
</script>
