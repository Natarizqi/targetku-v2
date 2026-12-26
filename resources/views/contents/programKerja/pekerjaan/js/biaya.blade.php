<script>
(() => {
    const fmtRp = (val) => 'Rp ' + Math.round(Number(val || 0)).toLocaleString('id-ID');

    const updateBiayaPreview = () => {
        const anggaran = Number(document.getElementById('biaya_pekerjaan_anggaran')?.value || 0);
        const inputVal = Number(document.getElementById('biayaPekerjaan')?.value || 0);
        const pct = anggaran > 0 ? Math.round((inputVal / anggaran) * 100) : 0;
        const barPct = Math.min(100, Math.max(0, pct));
        const sisa = anggaran - inputVal;
        const isOver = anggaran > 0 && inputVal > anggaran;

        const sisaEl = document.getElementById('biaya_preview_sisa');
        const pctEl = document.getElementById('biaya_preview_pct');
        const barEl = document.getElementById('biaya_preview_bar');

        if (sisaEl) {
            if (isOver) {
                sisaEl.textContent = `Melebihi pagu sebesar ${fmtRp(Math.abs(sisa))}`;
                sisaEl.className = 'text-destructive font-medium';
            } else {
                sisaEl.textContent = `Sisa anggaran: ${fmtRp(Math.max(0, sisa))}`;
                sisaEl.className = 'text-muted-foreground';
            }
        }
        if (pctEl) {
            pctEl.textContent = `${pct}%`;
            pctEl.className = `font-medium ${isOver ? 'text-destructive' : 'text-foreground'}`;
        }
        if (barEl) {
            barEl.style.width = `${barPct}%`;
            barEl.className = `h-full rounded-full transition-all ${isOver ? 'bg-destructive' : 'bg-primary'}`;
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('biayaPekerjaan')?.addEventListener('input', updateBiayaPreview);

        document.getElementById('form_biaya_pekerjaan')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('biaya_pekerjaan_id').value;
            await App.submitAjaxForm(e.target, {
                url: `{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/update-biaya`,
                method: 'PUT',
                tableSelector: '#table_pekerjaan',
                modalId: 'modal_biaya_pekerjaan',
                onSuccess: () => {
                    window.refreshKanbanBoard?.();
                    if (window.Livewire) window.Livewire.dispatch('updateData');
                },
            });
        });
    });

    window.openBiayaPekerjaanModal = (id, currentBiaya = 0, anggaran = 0, judul = '') => {
        const f = document.getElementById('form_biaya_pekerjaan');
        App.clearFormErrors(f);
        document.getElementById('biaya_pekerjaan_id').value = id;
        document.getElementById('biaya_pekerjaan_anggaran').value = Number(anggaran || 0);
        document.getElementById('biayaPekerjaan').value = Number(currentBiaya || 0);
        document.getElementById('biaya_modal_judul').textContent = judul || 'Pekerjaan';
        document.getElementById('biaya_modal_anggaran_text').textContent = fmtRp(anggaran);
        document.getElementById('biaya_modal_current_text').textContent = fmtRp(currentBiaya);
        updateBiayaPreview();
        App.openModal('modal_biaya_pekerjaan');
    };
})();
</script>
