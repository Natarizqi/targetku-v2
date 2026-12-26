<script>
(() => {
    const VIEW_STORAGE_KEY = 'targetku_pekerjaan_view';
    const STATUS_META = {
        todo: { label: 'Daftar Tunggu', cls: 'kt-badge-secondary' },
        doing: { label: 'Sedang Dikerjakan', cls: 'kt-badge-primary' },
        done: { label: 'Selesai', cls: 'kt-badge-success' },
        pending: { label: 'Ditunda', cls: 'kt-badge-warning' },
    };

    let currentView = 'table';
    let draggedId = null;
    let draggedFromStatus = null;
    let draggedTitle = '';

    const escapeHtml = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    const renderKanbanCard = (item) => {
        const isLocked = item.status_validasi === 'Y';
        const meta = STATUS_META[item.status] || STATUS_META.todo;
        const card = document.createElement('div');
        card.className = 'kanban-card rounded-lg border border-border bg-card p-3 flex flex-col gap-2.5 shadow-2xs hover:border-primary/40';
        card.dataset.cardId = item.id;
        card.dataset.cardStatus = item.status;
        if (!isLocked) {
            card.setAttribute('draggable', 'true');
            card.addEventListener('dragstart', (e) => {
                draggedId = item.id;
                draggedFromStatus = item.status;
                draggedTitle = item.judul || '';
                card.classList.add('is-dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(item.id));
            });
            card.addEventListener('dragend', () => {
                card.classList.remove('is-dragging');
                draggedId = null;
                draggedFromStatus = null;
                draggedTitle = '';
                document.querySelectorAll('.kanban-column.is-drag-over').forEach((c) => c.classList.remove('is-drag-over'));
            });
        }

        const safeTitleArg = JSON.stringify(item.judul || '').replace(/"/g, '&quot;');
        const badges = [];
        if (item.prioritas && item.prioritas !== '-') {
            badges.push(`<span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary">${escapeHtml(item.prioritas)}</span>`);
        }
        if (item.is_late) {
            badges.push(`<span class="kt-badge kt-badge-xs kt-badge-light kt-badge-destructive">Terlambat</span>`);
        }
        if (isLocked) {
            badges.push(`<button type="button" onclick="openValidasiMenu(this, ${item.id}, ${safeTitleArg})" class="app-status-pill kt-badge kt-badge-xs kt-badge-light kt-badge-success" title="Klik untuk ubah atau batalkan validasi"><i class="ki-filled ki-check-circle text-[10px]"></i><span>Tervalidasi</span><i class="ki-filled ki-down app-status-caret"></i></button>`);
        }

        const statusBtn = isLocked
            ? `<span class="kt-badge kt-badge-xs kt-badge-light ${meta.cls} inline-flex items-center gap-1"><i class="ki-filled ki-lock text-[10px]"></i>${meta.label}</span>`
            : `<button type="button" onclick="openPekerjaanStatusMenu(this, ${item.id}, '${escapeHtml(item.status)}', ${safeTitleArg})" class="app-status-pill kt-badge kt-badge-xs kt-badge-light ${meta.cls}"><span>${meta.label}</span><i class="ki-filled ki-down app-status-caret"></i></button>`;

        const validateBtn = (!isLocked && item.status === 'done')
            ? `<button type="button" onclick="confirmValidasiPekerjaan(${item.id}, false, ${safeTitleArg})" class="kt-btn kt-btn-xs kt-btn-outline border-primary/40 text-primary hover:bg-primary/5 h-6 px-2 text-[11px]" title="Validasi pekerjaan">Validasi</button>`
            : '';

        const anggotaList = Array.isArray(item.anggota) ? item.anggota : [];
        const anggotaSummary = anggotaList.length > 0
            ? `<button type="button" onclick="openAnggotaPekerjaanModal(${item.id})" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-border bg-muted/40 hover:border-primary/50 hover:bg-primary/5 hover:text-primary text-[11px] font-medium text-secondary-foreground transition-colors w-fit max-w-full" title="Anggota: ${escapeHtml(anggotaList.join(', '))} — klik untuk kelola"><i class="ki-filled ki-users text-[11px] shrink-0"></i><span class="tabular-nums">${anggotaList.length} anggota</span><i class="ki-filled ki-notepad-edit text-[10px] opacity-65 shrink-0"></i></button>`
            : `<button type="button" onclick="openAnggotaPekerjaanModal(${item.id})" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-dashed border-border text-[11px] text-muted-foreground hover:border-primary/50 hover:text-primary transition-colors w-fit"><i class="ki-filled ki-users text-[11px]"></i><span>Tambah Anggota</span></button>`;

        const kpiBlock = item.kpi
            ? (item.kpi_url
                ? `<a href="${escapeHtml(item.kpi_url)}" class="text-[11px] text-primary/90 hover:text-primary hover:underline truncate block" title="Buka Detail KPI: ${escapeHtml(item.kpi)}"><i class="ki-filled ki-chart-line-up text-[10px] me-1"></i>${escapeHtml(item.kpi)}</a>`
                : `<div class="text-[11px] text-primary/90 truncate" title="${escapeHtml(item.kpi)}"><i class="ki-filled ki-chart-line-up text-[10px] me-1"></i>${escapeHtml(item.kpi)}</div>`)
            : '';

        const anggaranNum = Number(item.anggaran ?? 0);
        const biayaNum = Number(item.biaya ?? 0);
        const biayaPct = anggaranNum > 0 ? Math.min(100, Math.round((biayaNum / anggaranNum) * 100)) : 0;
        const biayaOver = anggaranNum > 0 && biayaNum > anggaranNum;
        const fmtRp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        card.innerHTML = `
            <div class="flex flex-wrap items-center gap-1.5">${badges.join('')}</div>
            <button type="button" onclick="openDetailPekerjaanModal(${item.id})" class="text-left text-sm font-medium text-foreground hover:text-primary transition-colors leading-snug">${escapeHtml(item.judul)}</button>
            ${kpiBlock}
            <div class="flex flex-col gap-1.5 text-xs text-secondary-foreground pt-1.5 border-t border-border/60">
                <div class="flex items-center justify-between gap-2">
                    <span class="truncate"><i class="ki-filled ki-user text-[11px] me-1 text-muted-foreground"></i>${escapeHtml(item.leader)}</span>
                    <span class="shrink-0 tabular-nums ${item.is_late ? 'text-destructive font-medium' : 'text-muted-foreground'}">${escapeHtml(item.batas_waktu)}</span>
                </div>
                ${anggotaSummary}
                <button type="button" onclick="openBiayaPekerjaanModal(${item.id}, ${biayaNum}, ${anggaranNum}, ${safeTitleArg})" class="group flex flex-col gap-1 rounded-md border border-border bg-muted/30 hover:border-primary/50 hover:bg-primary/5 px-2 py-1.5 text-[11px] text-muted-foreground tabular-nums transition-colors text-left w-full" title="Klik untuk input/ubah realisasi biaya">
                    <div class="flex items-center justify-between gap-2 w-full">
                        <span class="font-semibold text-foreground group-hover:text-primary truncate">${fmtRp(biayaNum)}</span>
                        <i class="ki-filled ki-notepad-edit text-[11px] shrink-0 group-hover:text-primary"></i>
                    </div>
                    <div class="flex items-center gap-1.5 w-full">
                        <div class="flex-1 h-1.5 rounded-full bg-muted overflow-hidden">
                            <div class="h-full rounded-full ${biayaOver ? 'bg-destructive' : 'bg-primary'}" style="width: ${biayaPct}%"></div>
                        </div>
                        <span class="text-[10px] font-medium ${biayaOver ? 'text-destructive' : 'text-secondary-foreground'} shrink-0">${biayaPct}%</span>
                    </div>
                    <div class="text-[10px] text-muted-foreground truncate">Anggaran: ${fmtRp(anggaranNum)}</div>
                </button>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-1.5 pt-1.5 border-t border-border/60">
                <div class="flex items-center gap-1">${statusBtn}${validateBtn}</div>
                <div class="inline-flex items-center gap-0.5 shrink-0">
                    <button type="button" onclick="openDetailPekerjaanModal(${item.id})" class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost" title="Lihat Detail">
                        <i class="ki-filled ki-eye text-xs"></i>
                    </button>
                    <button type="button" onclick="openAnggotaPekerjaanModal(${item.id})" class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost" title="Kelola Anggota">
                        <i class="ki-filled ki-users text-xs"></i>
                    </button>
                    <button type="button" onclick="editPekerjaan(${item.id})" class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost" title="Ubah">
                        <i class="ki-filled ki-notepad-edit text-xs"></i>
                    </button>
                    <button type="button" onclick="openBiayaPekerjaanModal(${item.id}, ${biayaNum}, ${anggaranNum}, ${safeTitleArg})" class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost" title="Input Biaya">
                        <i class="ki-filled ki-wallet text-xs"></i>
                    </button>
                    <button type="button" onclick="openDokumenPekerjaanModal(${item.id}, ${safeTitleArg})" class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost relative" title="Dokumen Pendukung${Number(item.dokumen_count || 0) > 0 ? ` (${item.dokumen_count} file)` : ''}">
                        <i class="ki-filled ki-document text-xs"></i>
                        ${Number(item.dokumen_count || 0) > 0 ? `<span class="absolute -top-0.5 -right-0.5 min-w-[14px] h-3.5 px-0.5 rounded-full bg-primary text-primary-foreground text-[9px] font-semibold inline-flex items-center justify-center tabular-nums leading-none">${item.dokumen_count}</span>` : ''}
                    </button>
                </div>
            </div>
        `;

        return card;
    };

    window.refreshKanbanBoard = async () => {
        const search = document.getElementById('kanban_search_input')?.value || '';
        const prioritasId = document.getElementById('kanban_filter_prioritas')?.value || '';
        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (prioritasId) params.set('prioritasId', prioritasId);

        try {
            const res = await fetch(`{{ route('program-kerja.pekerjaan.kanban-data', $programKerja->id) }}?${params.toString()}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const payload = await res.json();
            const items = Array.isArray(payload.response) ? payload.response : [];

            const grouped = { todo: [], doing: [], done: [], pending: [] };
            items.forEach((item) => {
                const key = grouped[item.status] ? item.status : 'todo';
                grouped[key].push(item);
            });

            Object.entries(grouped).forEach(([colKey, colItems]) => {
                const listEl = document.querySelector(`[data-kanban-list="${colKey}"]`);
                const countEl = document.querySelector(`[data-kanban-count="${colKey}"]`);
                if (countEl) countEl.textContent = String(colItems.length);
                if (!listEl) return;

                listEl.innerHTML = '';
                if (colItems.length === 0) {
                    listEl.innerHTML = '<div class="text-center py-8 text-xs text-muted-foreground border border-dashed border-border/80 rounded-lg">Belum ada pekerjaan</div>';
                    return;
                }
                colItems.forEach((item) => listEl.appendChild(renderKanbanCard(item)));
            });
        } catch {
            App.toast('error', 'Gagal memuat papan Kanban pekerjaan');
        }
    };

    const setPekerjaanView = (mode) => {
        currentView = mode === 'kanban' ? 'kanban' : 'table';
        localStorage.setItem(VIEW_STORAGE_KEY, currentView);

        const tableWrap = document.getElementById('pekerjaan_table_view');
        const kanbanWrap = document.getElementById('pekerjaan_kanban_view');
        const btnTable = document.getElementById('btn_view_table');
        const btnKanban = document.getElementById('btn_view_kanban');

        tableWrap?.classList.toggle('hidden', currentView !== 'table');
        kanbanWrap?.classList.toggle('hidden', currentView !== 'kanban');
        kanbanWrap?.classList.toggle('flex', currentView === 'kanban');

        if (btnTable && btnKanban) {
            const activeCls = ['bg-card', 'text-foreground', 'shadow-xs'];
            const inactiveCls = ['text-secondary-foreground', 'hover:text-foreground'];

            [btnTable, btnKanban].forEach((btn) => {
                const isActive = btn.dataset.pekerjaanView === currentView;
                activeCls.forEach((c) => btn.classList.toggle(c, isActive));
                inactiveCls.forEach((c) => btn.classList.toggle(c, !isActive));
            });
        }

        if (currentView === 'kanban') {
            window.refreshKanbanBoard();
        } else {
            window.pekerjaanTable?.columns.adjust();
        }
    };

    window.setPekerjaanView = setPekerjaanView;

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-pekerjaan-view]').forEach((btn) => {
            btn.addEventListener('click', () => setPekerjaanView(btn.dataset.pekerjaanView));
        });

        let searchTimer = null;
        document.getElementById('kanban_search_input')?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => window.refreshKanbanBoard(), 250);
        });
        document.getElementById('kanban_filter_prioritas')?.addEventListener('change', () => window.refreshKanbanBoard());

        // Drag & Drop handlers on each Kanban column
        document.querySelectorAll('[data-kanban-col]').forEach((colEl) => {
            colEl.addEventListener('dragover', (e) => {
                if (!draggedId) return;
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                colEl.classList.add('is-drag-over');
            });
            colEl.addEventListener('dragleave', (e) => {
                if (!colEl.contains(e.relatedTarget)) {
                    colEl.classList.remove('is-drag-over');
                }
            });
            colEl.addEventListener('drop', async (e) => {
                e.preventDefault();
                colEl.classList.remove('is-drag-over');
                const targetStatus = colEl.dataset.kanbanCol;
                const cardId = draggedId || Number(e.dataTransfer.getData('text/plain'));
                const cardTitle = draggedTitle;
                if (!cardId || !targetStatus || targetStatus === draggedFromStatus) return;
                window.confirmAndUpdatePekerjaanStatus(cardId, targetStatus, cardTitle);
            });
        });

        const saved = localStorage.getItem(VIEW_STORAGE_KEY);
        if (saved === 'kanban') {
            setPekerjaanView('kanban');
        }
    });
})();
</script>
