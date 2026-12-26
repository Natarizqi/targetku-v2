<script>
window.RTState = {
    options: @json($initialOptions),
    modeKpi: @json($prefillKpiId ? 'existing' : 'new'),
    modeProker: 'new',
    prefillKpiId: @json($prefillKpiId),
};

(() => {
    const esc = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    const setSelectOptions = (selector, items, placeholder, valueKey = 'id', labelKey = 'label', selectedVal = '') => {
        const el = document.querySelector(selector);
        if (!el) return;
        el.innerHTML = `<option value="">${esc(placeholder)}</option>`;
        items.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = String(item[valueKey]);
            opt.textContent = String(item[labelKey]);
            el.appendChild(opt);
        });
        App.syncSelect?.(el, true);
        App.setSelectValue?.(el, selectedVal ? String(selectedVal) : '');
    };

    const renderExistingKpiPreview = () => {
        const id = document.getElementById('rt_existing_kpi_id')?.value || '';
        const box = document.getElementById('rt_existing_kpi_preview');
        if (!box) return;
        const found = (window.RTState.options.kpiList || []).find((k) => String(k.id) === String(id));
        if (!found) {
            box.classList.add('hidden');
            box.innerHTML = '';
            return;
        }
        box.innerHTML = `
            <span>Area: <strong class="text-foreground">${esc(found.area)}</strong></span>
            <span>Target: <strong class="text-foreground tabular-nums">${esc(found.target)}</strong></span>
            <span>Bobot: <strong class="text-foreground tabular-nums">${esc(found.bobot)}%</strong></span>
            <span>Tahun: <strong class="text-foreground tabular-nums">${esc(found.tahun)}</strong></span>
        `;
        box.classList.remove('hidden');
    };

    const renderExistingProkerPreview = () => {
        const id = document.getElementById('rt_existing_proker_id')?.value || '';
        const box = document.getElementById('rt_existing_proker_preview');
        if (!box) return;
        const found = (window.RTState.options.prokerList || []).find((p) => String(p.id) === String(id));
        if (!found) {
            box.classList.add('hidden');
            box.innerHTML = '';
            window.RTUpdateBudgetSummary?.();
            return;
        }
        box.innerHTML = `
            <span>Leader: <strong class="text-foreground">${esc(found.leader)}</strong></span>
            <span>Periode: <strong class="text-foreground tabular-nums">${esc(found.mulai || '-')} s.d. ${esc(found.batas_waktu || '-')}</strong></span>
            <span>Pagu Total: <strong class="text-foreground tabular-nums">${esc(found.total_biaya_human)}</strong></span>
            <span>Sisa Pagu: <strong class="text-primary tabular-nums">${esc(found.sisa_anggaran_human)}</strong></span>
        `;
        box.classList.remove('hidden');
        window.RTUpdateBudgetSummary?.();
    };

    const applyOptionsToUi = (keepSelections = false) => {
        const opts = window.RTState.options || {};
        const prevArea = keepSelections ? (document.getElementById('rt_area_kinerja')?.value || '') : '';
        const prevKpi = keepSelections
            ? (document.getElementById('rt_existing_kpi_id')?.value || '')
            : (window.RTState.prefillKpiId ? String(window.RTState.prefillKpiId) : '');
        const prevLeader = keepSelections ? (document.getElementById('rt_leader_proker')?.value || '') : '';
        const prevProker = keepSelections ? (document.getElementById('rt_existing_proker_id')?.value || '') : '';

        setSelectOptions('#rt_area_kinerja', opts.areaKinerja || [], 'Tanpa Area Kinerja', 'id', 'label', prevArea);
        setSelectOptions('#rt_existing_kpi_id', opts.kpiList || [], 'Pilih KPI eksisting...', 'id', 'label', prevKpi);
        setSelectOptions('#rt_leader_proker', opts.leaderList || [], 'Pilih Leader Program Kerja', 'id', 'nama', prevLeader);
        setSelectOptions('#rt_existing_proker_id', opts.prokerList || [], 'Pilih Program Kerja eksisting...', 'id', 'label', prevProker);

        renderExistingKpiPreview();
        renderExistingProkerPreview();
        window.RTSyncRepeaterSelects?.();
        window.RTUpdateBudgetSummary?.();
    };

    const fetchOptions = async () => {
        const instansiId = document.getElementById('rt_instansi_id')?.value || '';
        const tahun = document.getElementById('rt_tahun')?.value || '{{ $defaultTahun }}';

        // Sesuaikan default periode Proker baru saat tahun berubah
        const mulaiEl = document.getElementById('rt_mulai_proker');
        const batasEl = document.getElementById('rt_batas_proker');
        if (mulaiEl && tahun) mulaiEl.value = `${tahun}-01-01`;
        if (batasEl && tahun) batasEl.value = `${tahun}-12-31`;

        try {
            const url = `{{ route('program-kerja.rencana-terpadu.options') }}?instansi_id=${encodeURIComponent(instansiId)}&tahun=${encodeURIComponent(tahun)}`;
            const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await res.json();
            if (res.ok && json.response) {
                window.RTState.options = json.response;
                window.RTState.prefillKpiId = null;
                applyOptionsToUi(false);
            }
        } catch {
            App.toast('error', 'Gagal memuat opsi untuk instansi & tahun terpilih');
        }
    };

    const setKpiMode = (mode) => {
        window.RTState.modeKpi = mode;
        document.getElementById('rt_mode_kpi').value = mode;
        const activeCls = ['bg-card', 'text-foreground', 'shadow-xs'];
        const inactiveCls = ['text-secondary-foreground', 'hover:text-foreground'];

        document.querySelectorAll('[data-rt-kpi-mode]').forEach((btn) => {
            const active = btn.dataset.rtKpiMode === mode;
            activeCls.forEach((c) => btn.classList.toggle(c, active));
            inactiveCls.forEach((c) => btn.classList.toggle(c, !active));
        });

        ['new', 'existing', 'none'].forEach((m) => {
            document.getElementById(`rt_kpi_panel_${m}`)?.classList.toggle('hidden', m !== mode);
        });
        window.RTUpdateBudgetSummary?.();
    };

    const setProkerMode = (mode) => {
        window.RTState.modeProker = mode;
        document.getElementById('rt_mode_proker').value = mode;
        const activeCls = ['bg-card', 'text-foreground', 'shadow-xs'];
        const inactiveCls = ['text-secondary-foreground', 'hover:text-foreground'];

        document.querySelectorAll('[data-rt-proker-mode]').forEach((btn) => {
            const active = btn.dataset.rtProkerMode === mode;
            activeCls.forEach((c) => btn.classList.toggle(c, active));
            inactiveCls.forEach((c) => btn.classList.toggle(c, !active));
        });

        ['new', 'existing'].forEach((m) => {
            document.getElementById(`rt_proker_panel_${m}`)?.classList.toggle('hidden', m !== mode);
        });
        window.RTUpdateBudgetSummary?.();
    };

    const syncAutoAnggaranState = () => {
        const cb = document.getElementById('rt_auto_anggaran');
        const input = document.getElementById('rt_biaya_proker');
        const hint = document.getElementById('rt_biaya_proker_hint');
        if (!cb || !input) return;

        input.readOnly = cb.checked;
        input.classList.toggle('bg-muted/50', cb.checked);
        if (hint) {
            hint.textContent = cb.checked
                ? 'Pagu Program Kerja otomatis mengikuti total anggaran seluruh baris pekerjaan di Blok 3.'
                : 'Masukkan pagu anggaran manual. Pastikan mencukupi total anggaran seluruh baris pekerjaan.';
        }
        window.RTUpdateBudgetSummary?.();
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-rt-kpi-mode]').forEach((btn) => {
            btn.addEventListener('click', () => setKpiMode(btn.dataset.rtKpiMode));
        });
        document.querySelectorAll('[data-rt-proker-mode]').forEach((btn) => {
            btn.addEventListener('click', () => setProkerMode(btn.dataset.rtProkerMode));
        });

        document.getElementById('rt_instansi_id')?.addEventListener('change', fetchOptions);
        document.getElementById('rt_tahun')?.addEventListener('change', fetchOptions);
        document.getElementById('rt_existing_kpi_id')?.addEventListener('change', renderExistingKpiPreview);
        document.getElementById('rt_existing_proker_id')?.addEventListener('change', renderExistingProkerPreview);
        document.getElementById('rt_auto_anggaran')?.addEventListener('change', syncAutoAnggaranState);
        document.getElementById('rt_biaya_proker')?.addEventListener('input', () => window.RTUpdateBudgetSummary?.());

        applyOptionsToUi(false);
        setKpiMode(window.RTState.modeKpi);
        setProkerMode(window.RTState.modeProker);
        syncAutoAnggaranState();
    });
})();
</script>
