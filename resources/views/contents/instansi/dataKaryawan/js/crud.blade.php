<script>
const loadKaryawanMasters = async (instansiId = '', selectedJabatan = '', selectedUnitKerja = '', fallback = {}) => {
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
            let found = false;
            items.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = String(item.id);
                opt.textContent = item.nama;
                if (selectedVal && String(item.id) === String(selectedVal)) found = true;
                el.appendChild(opt);
            });
            if (selectedVal && !found && fallbackLabel) {
                const opt = document.createElement('option');
                opt.value = String(selectedVal);
                opt.textContent = fallbackLabel;
                el.appendChild(opt);
            }
            App.setSelectValue?.(`#${selectId}`, selectedVal ? String(selectedVal) : '');
        } catch {}
    };

    await Promise.all([
        fetchList('{{ route('data-pegawai.jabatan-list.show') }}', 'karyawan_jabatanId', selectedJabatan, 'Pilih Jabatan', fallback.jabatan || ''),
        fetchList('{{ route('data-pegawai.unit-kerja-list.show') }}', 'karyawan_unitKerjaId', selectedUnitKerja, 'Pilih Unit Kerja', fallback.unitKerja || ''),
    ]);
};

document.addEventListener('DOMContentLoaded', () => {
    const instansiEl = document.getElementById('karyawan_instansiId');
    instansiEl?.addEventListener('change', () => {
        if (window.__karyawanHydrating) return;
        loadKaryawanMasters(instansiEl.value || '', '', '');
    });

    const form = document.getElementById('form_karyawan');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('karyawan_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-karyawan') }}/${id}/update` : '{{ route('data-karyawan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_karyawan',
            modalId: 'modal_karyawan',
        });
    });
});

window.openKaryawanModal = async () => {
    const form = document.getElementById('form_karyawan');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('karyawan_id').value = '';
    document.querySelector('#modal_karyawan [data-modal-title]').textContent = 'Tambah Karyawan / Anggota';

    const defaultInst = document.getElementById('filter_instansi_karyawan')?.value || '';
    window.__karyawanHydrating = true;
    if (document.getElementById('karyawan_instansiId')) {
        App.setSelectValue?.('#karyawan_instansiId', defaultInst);
    }
    App.setSelectValue?.('#karyawan_statusData', 'Y');
    window.__karyawanHydrating = false;

    await loadKaryawanMasters(defaultInst, '', '');
    App.openModal('modal_karyawan');
};

window.editKaryawan = async (id) => {
    const form = document.getElementById('form_karyawan');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-karyawan') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data karyawan');
        return;
    }

    const k = data.response;
    window.__karyawanHydrating = true;
    document.getElementById('karyawan_id').value = k.id;
    if (document.getElementById('karyawan_instansiId')) {
        App.setSelectValue?.('#karyawan_instansiId', k.instansiId ? String(k.instansiId) : '');
    }
    document.getElementById('namaAnggota').value = k.namaAnggota || '';
    document.getElementById('karyawan_noHp').value = k.noHp || '';
    App.setSelectValue?.('#karyawan_statusData', k.statusData || 'Y');
    window.__karyawanHydrating = false;

    await loadKaryawanMasters(k.instansiId || '', k.jabatanId || '', k.unitKerjaId || '', {
        jabatan: k.jabatanNama || '',
        unitKerja: k.unitKerjaNama || '',
    });
    document.querySelector('#modal_karyawan [data-modal-title]').textContent = 'Ubah Data Karyawan / Anggota';
    App.openModal('modal_karyawan');
};
</script>
