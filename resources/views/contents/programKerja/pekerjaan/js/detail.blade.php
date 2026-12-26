<script>
window.openDetailPekerjaanModal = async (pekerjaanId) => {
    const loadingEl = document.getElementById('detail_pekerjaan_loading');
    const contentEl = document.getElementById('detail_pekerjaan_content');

    const esc = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    loadingEl.classList.remove('hidden');
    contentEl.classList.add('hidden');
    App.openModal('modal_detail_pekerjaan');

    try {
        const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${pekerjaanId}/show`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await res.json();
        if (!res.ok || !json.response) {
            throw new Error(json.message || 'Gagal memuat detail pekerjaan');
        }

        const d = json.response;
        const statusClsMap = {
            todo: 'kt-badge-secondary',
            doing: 'kt-badge-primary',
            done: 'kt-badge-success',
            pending: 'kt-badge-warning',
        };

        // Badges
        const badges = [];
        if (d.prioritas && d.prioritas !== '-') {
            const isUrgent = d.prioritas.toLowerCase().includes('urgent');
            badges.push(`<span class="kt-badge kt-badge-sm kt-badge-light ${isUrgent ? 'kt-badge-destructive' : 'kt-badge-secondary'}">${esc(d.prioritas)}</span>`);
        }
        badges.push(`<span class="kt-badge kt-badge-sm kt-badge-light ${statusClsMap[d.status] || 'kt-badge-secondary'}">${esc(d.status_label)}</span>`);
        if (d.status_validasi === 'Y') {
            const titleAttr = d.waktu_validasi ? ` title="Divalidasi pada ${esc(d.waktu_validasi)}"` : '';
            badges.push(`<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success inline-flex items-center gap-1"${titleAttr}><i class="ki-filled ki-check-circle text-xs"></i>Tervalidasi</span>`);
        }
        if (d.is_late) {
            badges.push(`<span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Terlambat</span>`);
        }
        document.getElementById('detail_pekerjaan_badges').innerHTML = badges.join('');

        // Judul & Catatan
        document.getElementById('detail_pekerjaan_judul').textContent = d.judul || '-';
        const catatanEl = document.getElementById('detail_pekerjaan_catatan');
        if (d.catatan && d.catatan.trim() !== '') {
            catatanEl.textContent = d.catatan;
            catatanEl.classList.remove('hidden');
        } else {
            catatanEl.textContent = '';
            catatanEl.classList.add('hidden');
        }

        // KPI Terkait
        const kpiEl = document.getElementById('detail_pekerjaan_kpi');
        if (d.kpi && d.kpi.nama) {
            kpiEl.innerHTML = `<a href="${esc(d.kpi.detail_url)}" class="inline-flex items-center gap-1.5 text-primary font-medium hover:underline"><i class="ki-filled ki-chart-line-up text-xs shrink-0"></i><span>${esc(d.kpi.nama)}</span></a>`;
        } else {
            kpiEl.innerHTML = '<span class="text-muted-foreground italic">Tidak dihubungkan ke KPI</span>';
        }

        // Batas Waktu & Leader
        const batasEl = document.getElementById('detail_pekerjaan_batas_waktu');
        batasEl.textContent = d.batas_waktu_human || '-';
        batasEl.classList.toggle('text-destructive', Boolean(d.is_late));
        document.getElementById('detail_pekerjaan_leader').textContent = d.leader || '-';

        // Biaya vs Pagu
        document.getElementById('detail_pekerjaan_biaya').textContent = d.biaya_human || 'Rp 0,00';
        document.getElementById('detail_pekerjaan_anggaran').textContent = `Pagu: ${d.anggaran_human || 'Rp 0,00'}`;
        const pct = Number(d.biaya_pct || 0);
        const over = Number(d.anggaran || 0) > 0 && Number(d.biaya || 0) > Number(d.anggaran || 0);
        const barEl = document.getElementById('detail_pekerjaan_biaya_bar');
        barEl.style.width = `${pct}%`;
        barEl.className = `h-full rounded-full transition-all ${over ? 'bg-destructive' : 'bg-primary'}`;
        document.getElementById('detail_pekerjaan_biaya_pct').textContent = `${pct}%`;

        // Anggota (Tabel)
        const anggotaTbody = document.getElementById('detail_pekerjaan_anggota_tbody');
        const members = Array.isArray(d.anggota_detail) && d.anggota_detail.length > 0
            ? d.anggota_detail
            : (Array.isArray(d.anggota) ? d.anggota.map((nama) => ({ nama, total_pekerjaan: 0, selesai: 0 })) : []);

        if (members.length > 0) {
            anggotaTbody.innerHTML = members
                .map((m, idx) => {
                    const parts = String(m.nama || 'A').trim().split(/\s+/);
                    const initials = ((parts[0]?.[0] || 'A') + (parts[1]?.[0] || '')).toUpperCase();
                    return `
                        <tr>
                            <td class="text-center text-muted-foreground tabular-nums">${idx + 1}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="size-6 rounded-full bg-primary/10 text-primary inline-flex items-center justify-center text-[10px] font-semibold shrink-0">${esc(initials)}</span>
                                    <span class="font-medium text-foreground">${esc(m.nama)}</span>
                                </div>
                            </td>
                            <td class="tabular-nums">
                                <span class="font-medium text-foreground">${Number(m.total_pekerjaan || 0)} pekerjaan</span>
                                <span class="text-muted-foreground mx-1">·</span>
                                <span class="text-emerald-600 dark:text-emerald-400">${Number(m.selesai || 0)} selesai</span>
                            </td>
                        </tr>
                    `;
                })
                .join('');
        } else {
            anggotaTbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted-foreground italic">Belum ada anggota yang ditugaskan.</td></tr>';
        }

        // Dokumen
        const dokEl = document.getElementById('detail_pekerjaan_dokumen');
        const docs = Array.isArray(d.dokumen) ? d.dokumen : [];
        if (docs.length > 0) {
            dokEl.innerHTML = docs
                .map((doc) => `
                    <div class="flex items-center justify-between gap-2 rounded-lg border border-border px-3 py-2 text-xs">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary shrink-0">${esc(doc.type)}</span>
                            <div class="min-w-0">
                                <div class="font-medium text-foreground truncate" title="${esc(doc.nama)}">${esc(doc.nama)}</div>
                                <div class="text-[11px] text-muted-foreground tabular-nums">${esc(doc.ukuran || '')}</div>
                            </div>
                        </div>
                        <a href="${esc(doc.download_url)}" class="kt-btn kt-btn-outline kt-btn-xs shrink-0" title="Unduh ${esc(doc.nama)}">
                            <i class="ki-filled ki-file-down text-xs"></i>
                            Unduh
                        </a>
                    </div>
                `)
                .join('');
        } else {
            dokEl.innerHTML = '<span class="text-xs text-muted-foreground italic">Belum ada dokumen pendukung.</span>';
        }

        // Quick action bindings (tutup modal detail lalu buka modal aksi tujuan)
        document.getElementById('detail_btn_biaya').onclick = () => {
            App.closeModal('modal_detail_pekerjaan');
            window.openBiayaPekerjaanModal(d.id, Number(d.biaya || 0), Number(d.anggaran || 0), d.judul || '');
        };
        document.getElementById('detail_btn_anggota').onclick = () => {
            App.closeModal('modal_detail_pekerjaan');
            window.openAnggotaPekerjaanModal(d.id);
        };
        document.getElementById('detail_btn_dokumen').onclick = () => {
            App.closeModal('modal_detail_pekerjaan');
            window.openDokumenPekerjaanModal(d.id, d.judul || '');
        };
        document.getElementById('detail_btn_edit').onclick = () => {
            App.closeModal('modal_detail_pekerjaan');
            window.editPekerjaan(d.id);
        };

        const forumBtn = document.getElementById('detail_btn_forum');
        if (d.forum_url) {
            forumBtn.href = d.forum_url;
            forumBtn.classList.remove('hidden');
        } else {
            forumBtn.classList.add('hidden');
        }

        loadingEl.classList.add('hidden');
        contentEl.classList.remove('hidden');
    } catch (err) {
        App.closeModal('modal_detail_pekerjaan');
        App.toast('error', err.message || 'Gagal memuat detail pekerjaan');
    }
};
</script>
