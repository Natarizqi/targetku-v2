<script>
(() => {
    let assignedMembers = [];
    let instansiCatalog = new Map();

    const esc = (str) => {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    };

    const getInitials = (nama) => {
        const parts = String(nama || 'A').trim().split(/\s+/);
        return ((parts[0]?.[0] || 'A') + (parts[1]?.[0] || '')).toUpperCase();
    };

    const renderPickerOptions = () => {
        const select = document.getElementById('anggota_picker_select');
        if (!select) return;

        const assignedLower = new Set(assignedMembers.map((m) => m.nama.toLowerCase()));
        select.innerHTML = '<option value="">Pilih anggota instansi atau ketik nama baru...</option>';

        instansiCatalog.forEach((info) => {
            if (!assignedLower.has(info.nama.toLowerCase())) {
                const opt = document.createElement('option');
                opt.value = info.nama;
                opt.textContent = `${info.nama}${info.total_pekerjaan > 0 ? ` (${info.total_pekerjaan} pekerjaan)` : ''}`;
                select.appendChild(opt);
            }
        });

        App.setSelectValue(select, '');
    };

    const renderMembersTable = () => {
        const tbody = document.getElementById('anggota_modal_tbody');
        const hiddenWrap = document.getElementById('anggota_hidden_inputs');
        const badgeEl = document.getElementById('anggota_modal_count_badge');

        if (badgeEl) {
            badgeEl.textContent = `${assignedMembers.length} anggota`;
        }

        if (hiddenWrap) {
            hiddenWrap.innerHTML = assignedMembers
                .map((m) => `<input type="hidden" name="anggotaPekerjaan[]" value="${esc(m.nama)}" />`)
                .join('');
        }

        if (!tbody) return;

        if (assignedMembers.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-6 text-muted-foreground">
                        Belum ada anggota yang ditugaskan. Pilih atau ketik nama di atas untuk menambahkan.
                    </td>
                </tr>
            `;
            renderPickerOptions();
            return;
        }

        tbody.innerHTML = assignedMembers
            .map((m, idx) => {
                const bebanHtml = m.is_new
                    ? '<span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary">Anggota baru</span>'
                    : `<div class="inline-flex flex-wrap items-center gap-1.5 tabular-nums">
                           <span class="font-medium text-foreground">${m.total_pekerjaan} pekerjaan</span>
                           <span class="text-muted-foreground">·</span>
                           <span class="text-emerald-600 dark:text-emerald-400">${m.selesai} selesai</span>
                       </div>`;

                return `
                    <tr>
                        <td class="text-center text-muted-foreground tabular-nums">${idx + 1}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="size-7 rounded-full bg-primary/10 text-primary inline-flex items-center justify-center text-[11px] font-semibold shrink-0">
                                    ${esc(getInitials(m.nama))}
                                </span>
                                <span class="font-medium text-foreground">${esc(m.nama)}</span>
                            </div>
                        </td>
                        <td>${bebanHtml}</td>
                        <td class="text-center">
                            <button type="button"
                                    onclick="removeAnggotaRow(${idx}, event)"
                                    class="kt-btn kt-btn-xs kt-btn-icon kt-btn-ghost text-muted-foreground hover:text-destructive"
                                    title="Hapus ${esc(m.nama)} dari pekerjaan">
                                <i class="ki-filled ki-trash text-xs"></i>
                            </button>
                        </td>
                    </tr>
                `;
            })
            .join('');

        renderPickerOptions();
    };

    const addSelectedAnggota = () => {
        const select = document.getElementById('anggota_picker_select');
        const ts = select?.tomselect;
        const raw = ts ? String(ts.getValue() || '').trim() : String(select?.value || '').trim();
        if (!raw) {
            App.toast('warning', 'Pilih atau ketik nama anggota terlebih dahulu');
            return;
        }

        const exists = assignedMembers.some((m) => m.nama.toLowerCase() === raw.toLowerCase());
        if (exists) {
            App.toast('info', `${raw} sudah ada dalam daftar anggota`);
            App.setSelectValue(select, '');
            return;
        }

        const fromCatalog = Array.from(instansiCatalog.values()).find(
            (c) => c.nama.toLowerCase() === raw.toLowerCase()
        );

        assignedMembers.push(
            fromCatalog
                ? { ...fromCatalog, is_new: false }
                : { id: null, nama: raw, total_pekerjaan: 0, selesai: 0, berjalan: 0, terlambat: 0, is_new: true }
        );

        renderMembersTable();
    };

    window.removeAnggotaRow = (idx, event) => {
        event?.stopPropagation();
        assignedMembers.splice(idx, 1);
        renderMembersTable();
    };

    window.openAnggotaPekerjaanModal = async (pekerjaanId) => {
        const form = document.getElementById('form_anggota_pekerjaan');
        const judulEl = document.getElementById('anggota_modal_judul');
        const leaderEl = document.getElementById('anggota_modal_leader');
        const tbody = document.getElementById('anggota_modal_tbody');

        form.action = `{{ url('program-kerja') }}/${PROKER_ID}/anggota-pekerjaan/${pekerjaanId}/store`;
        judulEl.textContent = 'Memuat...';
        leaderEl.textContent = '-';
        assignedMembers = [];
        instansiCatalog = new Map();
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center py-6 text-muted-foreground">Memuat daftar anggota...</td></tr>';
        }
        App.setSelectValue('#anggota_picker_select', '');

        App.openModal('modal_anggota_pekerjaan');

        try {
            const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/anggota-pekerjaan/${pekerjaanId}/show`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const json = await res.json();
            const data = json.response || {};

            judulEl.textContent = data.pekerjaan?.judul || '-';
            leaderEl.textContent = data.leaderPekerjaan?.nama_lengkap || '-';

            const catalog = Array.isArray(data.anggotaInstansiDetail) ? data.anggotaInstansiDetail : [];
            catalog.forEach((m) => instansiCatalog.set(m.nama.toLowerCase(), m));

            const current = Array.isArray(data.anggotaPekerjaanDetail) ? data.anggotaPekerjaanDetail : [];
            assignedMembers = current.map((m) => ({ ...m, is_new: false }));

            renderMembersTable();
        } catch {
            App.toast('error', 'Gagal memuat data anggota pekerjaan');
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('btn_tambah_anggota_row')?.addEventListener('click', (e) => {
            e.stopPropagation();
            addSelectedAnggota();
        });

        document.getElementById('form_anggota_pekerjaan')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.currentTarget;
            await App.submitAjaxForm(form, {
                url: form.action,
                method: 'POST',
                modalId: 'modal_anggota_pekerjaan',
                onSuccess: () => {
                    window.pekerjaanTable?.ajax.reload(null, false);
                    window.refreshKanbanBoard?.();
                    if (window.Livewire) window.Livewire.dispatch('updateData');
                },
            });
        });
    });
})();
</script>
