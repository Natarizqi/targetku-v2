<script>
(() => {
    let rowCounter = 0;

    const esc = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    const fmtRp = (n) => 'Rp ' + Math.round(Number(n || 0)).toLocaleString('id-ID');

    const getDefaultLeaderId = () => {
        if (window.RTState.modeProker === 'new') {
            return document.getElementById('rt_leader_proker')?.value || (window.RTState.options.leaderList?.[0]?.id ?? '');
        }
        const prokerId = document.getElementById('rt_existing_proker_id')?.value || '';
        const found = (window.RTState.options.prokerList || []).find((p) => String(p.id) === String(prokerId));
        return found?.leader_id || (window.RTState.options.leaderList?.[0]?.id ?? '');
    };

    const getDefaultBatasWaktu = () => {
        if (window.RTState.modeProker === 'new') {
            return document.getElementById('rt_batas_proker')?.value || '{{ $defaultTahun }}-12-31';
        }
        const prokerId = document.getElementById('rt_existing_proker_id')?.value || '';
        const found = (window.RTState.options.prokerList || []).find((p) => String(p.id) === String(prokerId));
        return found?.batas_waktu || '{{ $defaultTahun }}-12-31';
    };

    const buildLeaderOptionsHtml = (selectedId = '') => {
        const leaders = window.RTState.options.leaderList || [];
        return '<option value="">Pilih Leader</option>' + leaders
            .map((l) => `<option value="${l.id}" ${String(l.id) === String(selectedId) ? 'selected' : ''}>${esc(l.nama)}</option>`)
            .join('');
    };

    const buildPrioritasOptionsHtml = (selectedId = '') => {
        const list = window.RTState.options.prioritasList || [];
        const fallback = selectedId || (list[0]?.id ?? '');
        return '<option value="">Pilih Prioritas</option>' + list
            .map((pr) => `<option value="${pr.id}" ${String(pr.id) === String(fallback) ? 'selected' : ''}>${esc(pr.nama)}</option>`)
            .join('');
    };

    const renumberRows = () => {
        const rows = document.querySelectorAll('#rt_pekerjaan_list [data-rt-row]');
        rows.forEach((row, idx) => {
            const numEl = row.querySelector('[data-rt-row-num]');
            if (numEl) numEl.textContent = `Pekerjaan #${idx + 1}`;
        });
        document.getElementById('rt_pekerjaan_empty')?.classList.toggle('hidden', rows.length > 0);
    };

    const updateBudgetSummary = () => {
        const rows = Array.from(document.querySelectorAll('#rt_pekerjaan_list [data-rt-row]'));
        const totalPekerjaan = rows.reduce((sum, row) => {
            const val = Number(row.querySelector('[data-rt-anggaran]')?.value || 0);
            return sum + (Number.isFinite(val) ? val : 0);
        }, 0);

        const modeKpi = window.RTState.modeKpi;
        const modeProker = window.RTState.modeProker;
        const autoAnggaran = document.getElementById('rt_auto_anggaran')?.checked ?? false;
        const biayaProkerInput = document.getElementById('rt_biaya_proker');

        let paguLimit = 0;
        let isOver = false;

        if (modeProker === 'new') {
            if (autoAnggaran && biayaProkerInput) {
                biayaProkerInput.value = Math.round(totalPekerjaan);
            }
            paguLimit = Number(biayaProkerInput?.value || 0);
            isOver = !autoAnggaran && totalPekerjaan > paguLimit;
        } else {
            const prokerId = document.getElementById('rt_existing_proker_id')?.value || '';
            const found = (window.RTState.options.prokerList || []).find((p) => String(p.id) === String(prokerId));
            paguLimit = Number(found?.sisa_anggaran ?? 0);
            isOver = Boolean(found) && totalPekerjaan > paguLimit;
        }

        const countEl = document.getElementById('rt_sum_count');
        const sumPekEl = document.getElementById('rt_sum_pekerjaan');
        const sumPaguEl = document.getElementById('rt_sum_pagu');
        const statusEl = document.getElementById('rt_sum_status');
        const stickyEl = document.getElementById('rt_sticky_summary');

        if (countEl) countEl.textContent = `${rows.length} pekerjaan`;
        if (sumPekEl) sumPekEl.textContent = fmtRp(totalPekerjaan);
        if (sumPaguEl) sumPaguEl.textContent = fmtRp(paguLimit);

        if (statusEl) {
            if (isOver) {
                statusEl.textContent = `Melebihi pagu (${fmtRp(totalPekerjaan - paguLimit)})`;
                statusEl.className = 'kt-badge kt-badge-xs kt-badge-light kt-badge-destructive';
            } else if (modeProker === 'new' && autoAnggaran) {
                statusEl.textContent = 'Pagu dihitung otomatis';
                statusEl.className = 'kt-badge kt-badge-xs kt-badge-light kt-badge-primary';
            } else {
                const sisa = Math.max(0, paguLimit - totalPekerjaan);
                statusEl.textContent = `Sisa pagu: ${fmtRp(sisa)}`;
                statusEl.className = 'kt-badge kt-badge-xs kt-badge-light kt-badge-success';
            }
        }

        if (stickyEl) {
            const kpiLabel = modeKpi === 'new' ? 'KPI Baru' : (modeKpi === 'existing' ? 'KPI Eksisting' : 'Tanpa KPI');
            const prokerLabel = modeProker === 'new' ? 'Proker Baru' : 'Proker Eksisting';
            stickyEl.textContent = `${kpiLabel} · ${prokerLabel} · ${rows.length} Pekerjaan · Total ${fmtRp(totalPekerjaan)}`;
        }
    };

    const addPekerjaanRow = (preset = {}) => {
        const listEl = document.getElementById('rt_pekerjaan_list');
        if (!listEl) return;

        const idx = rowCounter++;
        const defaultLeader = preset.leader_id ?? getDefaultLeaderId();
        const defaultBatas = preset.batas_waktu ?? getDefaultBatasWaktu();
        const defaultPrioritas = preset.prioritas_id ?? '';
        const defaultStatus = preset.status ?? 'todo';
        const defaultAnggaran = preset.anggaran ?? 0;

        const row = document.createElement('div');
        row.className = 'rounded-lg border border-border bg-muted/20 p-3.5 flex flex-col gap-3';
        row.setAttribute('data-rt-row', String(idx));
        row.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span data-rt-row-num class="text-xs font-semibold text-foreground">Pekerjaan #${idx + 1}</span>
                <button type="button" data-rt-remove-row class="kt-btn kt-btn-ghost kt-btn-xs text-muted-foreground hover:text-destructive px-2" title="Hapus baris pekerjaan">
                    <i class="ki-filled ki-trash text-xs"></i>
                    Hapus
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Judul Pekerjaan <span class="text-destructive">*</span></label>
                    <input type="text" name="pekerjaan[${idx}][judul]" class="kt-input kt-input-sm" placeholder="Contoh: Penyusunan SOP & Pelatihan Tim" value="${esc(preset.judul || '')}" />
                </div>
                <div class="md:col-span-4 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Leader <span class="text-destructive">*</span></label>
                    <select name="pekerjaan[${idx}][leader_id]" data-rt-leader-select class="kt-select kt-select-sm">
                        ${buildLeaderOptionsHtml(defaultLeader)}
                    </select>
                </div>
                <div class="md:col-span-3 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Prioritas <span class="text-destructive">*</span></label>
                    <select name="pekerjaan[${idx}][prioritas_id]" data-rt-prioritas-select class="kt-select kt-select-sm">
                        ${buildPrioritasOptionsHtml(defaultPrioritas)}
                    </select>
                </div>
                <div class="md:col-span-3 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Batas Waktu <span class="text-destructive">*</span></label>
                    <input type="date" name="pekerjaan[${idx}][batas_waktu]" class="kt-input kt-input-sm tabular-nums" value="${esc(defaultBatas)}" />
                </div>
                <div class="md:col-span-3 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Anggaran (Rp) <span class="text-destructive">*</span></label>
                    <input type="number" name="pekerjaan[${idx}][anggaran]" data-rt-anggaran class="kt-input kt-input-sm tabular-nums" min="0" value="${Number(defaultAnggaran)}" />
                </div>
                <div class="md:col-span-3 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Status Awal</label>
                    <select name="pekerjaan[${idx}][status]" class="kt-select kt-select-sm">
                        <option value="todo" ${defaultStatus === 'todo' ? 'selected' : ''}>Daftar Tunggu</option>
                        <option value="doing" ${defaultStatus === 'doing' ? 'selected' : ''}>Sedang Dikerjakan</option>
                        <option value="pending" ${defaultStatus === 'pending' ? 'selected' : ''}>Ditunda</option>
                    </select>
                </div>
                <div class="md:col-span-3 flex flex-col gap-1">
                    <label class="text-[11px] font-medium text-secondary-foreground">Catatan (Opsional)</label>
                    <input type="text" name="pekerjaan[${idx}][catatan]" class="kt-input kt-input-sm" placeholder="Keterangan singkat..." value="${esc(preset.catatan || '')}" />
                </div>
            </div>
        `;

        listEl.appendChild(row);
        App.initSelects?.(row);

        row.querySelector('[data-rt-remove-row]')?.addEventListener('click', () => {
            row.remove();
            renumberRows();
            updateBudgetSummary();
        });
        row.querySelector('[data-rt-anggaran]')?.addEventListener('input', updateBudgetSummary);

        renumberRows();
        updateBudgetSummary();
    };

    const syncRepeaterSelects = () => {
        const leaders = window.RTState.options.leaderList || [];
        const prioritas = window.RTState.options.prioritasList || [];

        document.querySelectorAll('#rt_pekerjaan_list [data-rt-row]').forEach((row) => {
            const leaderSel = row.querySelector('[data-rt-leader-select]');
            if (leaderSel) {
                const current = leaderSel.value;
                const stillExists = leaders.some((l) => String(l.id) === String(current));
                leaderSel.innerHTML = buildLeaderOptionsHtml(stillExists ? current : (leaders[0]?.id ?? ''));
                App.syncSelect?.(leaderSel, true);
                App.setSelectValue?.(leaderSel, stillExists ? current : String(leaders[0]?.id ?? ''));
            }

            const prioSel = row.querySelector('[data-rt-prioritas-select]');
            if (prioSel) {
                const current = prioSel.value;
                const stillExists = prioritas.some((p) => String(p.id) === String(current));
                prioSel.innerHTML = buildPrioritasOptionsHtml(stillExists ? current : (prioritas[0]?.id ?? ''));
                App.syncSelect?.(prioSel, true);
                App.setSelectValue?.(prioSel, stillExists ? current : String(prioritas[0]?.id ?? ''));
            }
        });
    };

    window.RTAddPekerjaanRow = addPekerjaanRow;
    window.RTUpdateBudgetSummary = updateBudgetSummary;
    window.RTSyncRepeaterSelects = syncRepeaterSelects;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('rt_btn_add_pekerjaan')?.addEventListener('click', () => addPekerjaanRow());
        // Siapkan 1 baris awal agar user langsung bisa mengisi
        addPekerjaanRow();
    });
})();
</script>
