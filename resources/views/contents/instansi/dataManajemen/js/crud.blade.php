<script>
const loadJabatanAndUnitKerja = async (instansiId = '', selectedJabatan = '', selectedUnitKerja = '', fallbackLabels = {}) => {
    const fetchList = async (url, selectId, selectedVal, placeholder, fallbackLabel = '') => {
        const el = document.getElementById(selectId);
        if (!el) return;
        el.innerHTML = `<option value="">${placeholder}</option>`;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ search: '', page: 1, instansiId: instansiId || '' }),
            });
            const data = await res.json();
            const items = data?.response?.data || [];
            let foundSelected = false;
            items.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = String(item.id);
                opt.textContent = item.nama;
                if (selectedVal && String(item.id) === String(selectedVal)) foundSelected = true;
                el.appendChild(opt);
            });
            if (selectedVal && !foundSelected && fallbackLabel && fallbackLabel !== '-') {
                const opt = document.createElement('option');
                opt.value = String(selectedVal);
                opt.textContent = fallbackLabel;
                el.appendChild(opt);
            }
            App.setSelectValue?.(`#${selectId}`, selectedVal ? String(selectedVal) : '');
        } catch {}
    };

    await Promise.all([
        fetchList('{{ route('data-pegawai.jabatan-list.show') }}', 'jabatan_sdm', selectedJabatan, 'Pilih Jabatan', fallbackLabels.jabatan || ''),
        fetchList('{{ route('data-pegawai.unit-kerja-list.show') }}', 'unitKerja_sdm', selectedUnitKerja, 'Pilih Unit Kerja', fallbackLabels.unitKerja || ''),
    ]);
};

document.addEventListener('DOMContentLoaded', () => {
    const instansiSelect = document.getElementById('instansiId');
    instansiSelect?.addEventListener('change', () => {
        if (window.__manajemenHydrating) return;
        loadJabatanAndUnitKerja(instansiSelect.value || '', '', '');
    });

    const form = document.getElementById('form_manajemen');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('manajemen_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-manajemen') }}/${id}/update` : '{{ route('data-manajemen.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_manajemen',
            modalId: 'modal_manajemen',
        });
    });
});

window.openManajemenModal = async () => {
    const form = document.getElementById('form_manajemen');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('manajemen_id').value = '';
    document.querySelector('#modal_manajemen [data-modal-title]').textContent = 'Tambah SDM Manajemen';

    const filterInst = document.getElementById('filter_instansi_manajemen')?.value;
    const defaultInst = filterInst && filterInst !== 'semua' ? filterInst : '';
    window.__manajemenHydrating = true;
    if (document.getElementById('instansiId')) {
        App.setSelectValue?.('#instansiId', defaultInst);
    }
    App.setSelectValue?.('#kelamin', 'L');
    App.setSelectValue?.('#status_sdm', 'Y');
    window.__manajemenHydrating = false;

    await loadJabatanAndUnitKerja(defaultInst, '', '');
    App.openModal('modal_manajemen');
};

window.editManajemen = async (id) => {
    const form = document.getElementById('form_manajemen');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-manajemen') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data SDM');
        return;
    }

    const m = data.response;
    window.__manajemenHydrating = true;
    document.getElementById('manajemen_id').value = m.id;
    if (document.getElementById('instansiId')) {
        App.setSelectValue?.('#instansiId', m.instansi_id ? String(m.instansi_id) : '');
    }
    document.getElementById('gelarDepan').value = m.gelar_depan || '';
    document.getElementById('namaLengkap').value = m.nama_lengkap || '';
    document.getElementById('gelarBelakang').value = m.gelar_belakang || '';
    App.setSelectValue?.('#kelamin', m.kelamin || 'L');
    App.setSelectValue?.('#status_sdm', m.status || 'Y');
    document.getElementById('email_sdm').value = m.user?.email || '';
    document.getElementById('noHp_sdm').value = m.no_hp || '';
    window.__manajemenHydrating = false;

    await loadJabatanAndUnitKerja(m.instansi_id || '', m.jabatan || '', m.unit_kerja_id || '', {
        jabatan: m.jabatanNama || '',
        unitKerja: m.unitKerjaNama || '',
    });
    document.querySelector('#modal_manajemen [data-modal-title]').textContent = 'Ubah SDM Manajemen';
    App.openModal('modal_manajemen');
};
</script>
