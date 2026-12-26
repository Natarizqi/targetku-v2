<script>
const loadPekerjaanLeader = async (selectedId = '', selectedLabel = '') => {
    const select = document.getElementById('leaderPekerjaan');
    select.innerHTML = '<option value="">Pilih Leader</option>';
    let foundSelected = false;
    try {
        const res = await fetch('{{ route('program-kerja.pekerjaan.pilih-leader', $programKerja->id) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ search: '' }),
        });
        const data = await res.json();
        const items = Array.isArray(data.response) ? data.response : (data.response?.data || []);
        items.forEach((u) => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.nama_lengkap || u.name || u.text;
            if (selectedId && String(selectedId) === String(u.id)) {
                opt.selected = true;
                foundSelected = true;
            }
            select.appendChild(opt);
        });
    } catch {}
    if (selectedId && !foundSelected) {
        const opt = document.createElement('option');
        opt.value = selectedId;
        opt.textContent = selectedLabel || `Leader #${selectedId}`;
        opt.selected = true;
        select.appendChild(opt);
    }
    App.syncSelect?.(select, true);
    App.setSelectValue?.(select, selectedId ? String(selectedId) : '');
};

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('pekerjaan_id').value;
        await App.submitAjaxForm(e.target, {
            url: id
                ? `{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/update`
                : '{{ route('program-kerja.pekerjaan.store', $programKerja->id) }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_pekerjaan',
            modalId: 'modal_pekerjaan',
            onSuccess: () => {
                window.refreshKanbanBoard?.();
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });

    document.getElementById('form_import_pekerjaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.pekerjaan.import.store', $programKerja->id) }}',
            method: 'POST',
            tableSelector: '#table_pekerjaan',
            modalId: 'modal_import_pekerjaan',
            onSuccess: () => {
                window.refreshKanbanBoard?.();
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openPekerjaanModal = async (defaultStatus = 'todo') => {
    const f = document.getElementById('form_pekerjaan');
    f.reset();
    App.clearFormErrors(f);
    document.getElementById('pekerjaan_id').value = '';
    document.querySelector('#modal_pekerjaan [data-modal-title]').textContent = 'Tambah Pekerjaan';
    await loadPekerjaanLeader('');
    App.setSelectValue?.('#kpiPekerjaan', '');
    App.setSelectValue?.('#pekerjaan_status', defaultStatus || 'todo');
    App.openModal('modal_pekerjaan');
};

window.editPekerjaan = async (id) => {
    const f = document.getElementById('form_pekerjaan');
    App.clearFormErrors(f);
    const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/pekerjaan/${id}/edit`, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok || !data.response) {
        return App.toast(res.status === 400 ? 'warning' : 'error', data.message || 'Gagal memuat pekerjaan');
    }
    const p = data.response;
    await loadPekerjaanLeader(p.leaderId || '', p.leader || '');
    document.getElementById('pekerjaan_id').value = id;
    document.getElementById('namaPekerjaan').value = p.namaPekerjaan || p.judul || '';
    App.setSelectValue?.('#kpiPekerjaan', p.kpiId ?? p.kpiPekerjaan ?? '');
    App.setSelectValue?.('#prioritasPekerjaan', p.prioritasId ?? p.prioritas ?? '');
    document.getElementById('pekerjaan_batasWaktu').value = (p.batasWaktu || '').slice(0, 10);
    document.getElementById('anggaranBiayaPekerjaan').value = p.anggaran ?? 0;
    App.setSelectValue?.('#pekerjaan_status', p.statusPekerjaan || 'todo');
    document.getElementById('pekerjaan_catatan').value = p.catatan || '';
    document.querySelector('#modal_pekerjaan [data-modal-title]').textContent = 'Ubah Pekerjaan';
    App.openModal('modal_pekerjaan');
};

window.validasiPekerjaan = async (id) => {
    const res = await fetch('{{ route('program-kerja.pekerjaan.validasi', $programKerja->id) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ id }),
    });
    const data = await res.json().catch(() => ({}));
    App.toast(res.ok ? 'success' : 'error', data.message || 'Status validasi diperbarui');
    window.pekerjaanTable?.ajax.reload(null, false);
    window.refreshKanbanBoard?.();
    if (window.Livewire) window.Livewire.dispatch('updateData');
};

window.confirmValidasiPekerjaan = (id, isCurrentlyValidated = false, judul = '') => {
    const d = document.createElement('div');
    d.textContent = judul || 'pekerjaan ini';
    const safeTitle = d.innerHTML;

    if (isCurrentlyValidated) {
        App.confirmAction({
            title: 'Batalkan Validasi Pekerjaan?',
            messageHtml: `<p>Batalkan validasi untuk <strong class="text-foreground">${safeTitle}</strong>?</p><p class="text-xs text-muted-foreground mt-2">Status dan detail pekerjaan akan terbuka kembali sehingga dapat diubah atau diedit.</p>`,
            confirmText: 'Ya, Batalkan Validasi',
            onConfirm: () => window.validasiPekerjaan(id),
        });
        return;
    }

    App.confirmAction({
        title: 'Validasi Pekerjaan?',
        messageHtml: `<p>Tandai <strong class="text-foreground">${safeTitle}</strong> sebagai <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Tervalidasi</span>?</p><p class="text-xs text-muted-foreground mt-2">Setelah divalidasi, status &amp; detail pekerjaan akan dikunci hingga validasi dibatalkan.</p>`,
        confirmText: 'Ya, Validasi',
        onConfirm: () => window.validasiPekerjaan(id),
    });
};

window.openValidasiMenu = (triggerEl, id, judul = '') => {
    App.openStatusMenu(
        triggerEl,
        [
            {
                value: 'Y',
                label: 'Tervalidasi',
                icon: 'ki-filled ki-check-circle text-sm text-emerald-600 dark:text-emerald-400',
            },
            {
                value: 'N',
                label: 'Batalkan Validasi',
                icon: 'ki-filled ki-cross-circle text-sm',
                tone: 'destructive',
            },
        ],
        'Y',
        (nextVal) => {
            if (nextVal === 'N') {
                window.confirmValidasiPekerjaan(id, true, judul);
            }
        }
    );
};
</script>
