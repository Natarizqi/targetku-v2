@extends('layouts.app')

@section('title', 'Data Manajemen SDM')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Data Manajemen SDM" subtitle="Kelola anggota manajemen per instansi, jabatan, unit kerja, reset akun, dan impor Excel">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="App.openModal('modal_import_manajemen')">
                <i class="ki-filled ki-file-up text-sm"></i>
                Impor Excel
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openManajemenModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah SDM
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Manajemen SDM" tableId="table_manajemen">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 min-w-[240px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_manajemen">Filter Instansi</label>
                    <select id="filter_instansi_manajemen" class="kt-select kt-select-sm">
                        <option value="semua">Semua Instansi</option>
                        @foreach($instansiManajemen as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot:filters>
        @endif

        <x-slot:thead>
            <tr>
                <th>No. Reg</th>
                <th>Nama Lengkap</th>
                <th>Instansi</th>
                <th>Jabatan</th>
                <th>Unit Kerja</th>
                <th>Subscribe</th>
                <th>Status</th>
                <th class="w-[150px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Create / Edit SDM --}}
    <x-modal id="modal_manajemen" title="Tambah SDM Manajemen" size="max-w-[640px]">
        <form id="form_manajemen" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="manajemen_id" value="" />

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="instansiId">Instansi</label>
                    <select id="instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansiManajemen as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="gelarDepan">Gelar Depan</label>
                    <input type="text" id="gelarDepan" name="gelarDepan" class="kt-input" placeholder="Dr., dr., dll." />
                </div>
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label class="kt-form-label text-sm" for="namaLengkap">Nama Lengkap</label>
                    <input type="text" id="namaLengkap" name="namaLengkap" class="kt-input" placeholder="Nama lengkap SDM" required />
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="gelarBelakang">Gelar Belakang</label>
                    <input type="text" id="gelarBelakang" name="gelarBelakang" class="kt-input" placeholder="S.Kom, M.M." />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kelamin">Jenis Kelamin</label>
                    <select id="kelamin" name="kelamin" class="kt-select" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="status_sdm">Status</label>
                    <select id="status_sdm" name="status" class="kt-select" required>
                        <option value="Y">Aktif</option>
                        <option value="N">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="email_sdm">Email</label>
                    <input type="email" id="email_sdm" name="email" class="kt-input" placeholder="nama@instansi.id" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="noHp_sdm">No. HP</label>
                    <input type="text" id="noHp_sdm" name="noHp" class="kt-input" placeholder="08xxxxxxxxxx" />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="jabatan_sdm">Jabatan</label>
                    <select id="jabatan_sdm" name="jabatan" class="kt-select">
                        <option value="">Pilih Jabatan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="unitKerja_sdm">Unit Kerja</label>
                    <select id="unitKerja_sdm" name="unitKerja" class="kt-select">
                        <option value="">Pilih Unit Kerja</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Preview SDM --}}
    <x-modal id="modal_preview_manajemen" title="Detail SDM Manajemen" size="max-w-[520px]">
        <div id="preview_manajemen_body" class="flex flex-col gap-3 text-sm"></div>
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
    </x-modal>

    {{-- Modal Subscribe SDM --}}
    <x-modal id="modal_subscribe_manajemen" title="Atur Paket Subscribe SDM" size="max-w-[440px]">
        <form id="form_subscribe_manajemen" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="sub_manajemen_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="selectUpdateSubscribeManajemen">Paket Subscribe</label>
                <select id="selectUpdateSubscribeManajemen" name="selectUpdateSubscribe" class="kt-select" required>
                    <option value="">Pilih Paket</option>
                    @foreach($paketSubscribe as $paket)
                        <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->lama_masa_subscribe }} hari)</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Import Excel --}}
    <x-modal id="modal_import_manajemen" title="Impor Data Manajemen (Excel)" size="max-w-[640px]">
        <form id="form_import_manajemen" class="flex flex-col gap-4" enctype="multipart/form-data">
            @csrf
            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="import_instansi_id">Instansi Tujuan</label>
                    <select id="import_instansi_id" name="instansi_id" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansiManajemen as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="data_manajemen_import">File Excel (.xlsx / .xls)</label>
                <input type="file" id="data_manajemen_import" name="data_manajemen_import" class="kt-input pt-2" accept=".xlsx,.xls" required />
                <a href="{{ asset('assets/media/template/TemplateImportDataManajemen.xlsx') }}" class="text-xs kt-link mt-1 inline-flex items-center gap-1" download>
                    <i class="ki-filled ki-file-down text-xs"></i>
                    Unduh Template Import Data Manajemen
                </a>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Proses Impor</button>
            </div>
        </form>

        <div class="mt-5 pt-4 border-t border-border">
            @livewire('data-manajemen.import-result')
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
const loadJabatanAndUnitKerja = async (selectedJabatan = '', selectedUnitKerja = '') => {
    const fetchList = async (url, selectId, selectedVal, placeholder) => {
        const el = document.getElementById(selectId);
        if (!el) return;
        el.innerHTML = `<option value="">${placeholder}</option>`;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ search: '', page: 1 }),
            });
            const data = await res.json();
            const items = data?.response?.data || [];
            items.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.nama;
                if (String(selectedVal) === String(item.id)) opt.selected = true;
                el.appendChild(opt);
            });
        } catch {}
    };

    await Promise.all([
        fetchList('{{ route('data-pegawai.jabatan-list.show') }}', 'jabatan_sdm', selectedJabatan, 'Pilih Jabatan'),
        fetchList('{{ route('data-pegawai.unit-kerja-list.show') }}', 'unitKerja_sdm', selectedUnitKerja, 'Pilih Unit Kerja'),
    ]);
};

document.addEventListener('DOMContentLoaded', () => {
    const dt = $('#table_manajemen').DataTable({
        ajax: {
            url: '{{ route('data-manajemen.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansi_manajemen_id = document.getElementById('filter_instansi_manajemen')?.value || 'semua';
            },
        },
        columns: [
            { data: 'noreg', name: 'noreg' },
            { data: 'namaManajemen', name: 'nama_lengkap' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'jabatanNama', name: 'jabatanNama', orderable: false, searchable: false },
            { data: 'unitKerjaNama', name: 'unitKerjaNama', orderable: false, searchable: false },
            { data: 'subscribe', name: 'subscribe', orderable: false, searchable: false },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_instansi_manajemen')?.addEventListener('change', () => dt.ajax.reload());

    const form = document.getElementById('form_manajemen');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('manajemen_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-manajemen') }}/${id}/update` : '{{ route('data-manajemen.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_manajemen',
            modalId: 'modal_manajemen',
        });
    });

    const formSub = document.getElementById('form_subscribe_manajemen');
    formSub.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('sub_manajemen_id').value;
        await App.submitAjaxForm(formSub, {
            url: `{{ url('data-manajemen') }}/${id}/update-subscribe`,
            method: 'PUT',
            tableSelector: '#table_manajemen',
            modalId: 'modal_subscribe_manajemen',
        });
    });

    const formImport = document.getElementById('form_import_manajemen');
    formImport.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(formImport, {
            url: '{{ route('data-manajemen.import') }}',
            method: 'POST',
            tableSelector: '#table_manajemen',
            onSuccess: (payload) => {
                if (window.Livewire && payload?.response?.id_user_baru) {
                    window.Livewire.dispatch('importPesertaResult', { id_user_baru: payload.response.id_user_baru });
                }
            },
        });
    });
});

window.openManajemenModal = async () => {
    const form = document.getElementById('form_manajemen');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('manajemen_id').value = '';
    document.querySelector('#modal_manajemen [data-modal-title]').textContent = 'Tambah SDM Manajemen';
    await loadJabatanAndUnitKerja();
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
    await loadJabatanAndUnitKerja(m.jabatan, m.unit_kerja_id);
    document.getElementById('manajemen_id').value = m.id;
    if (document.getElementById('instansiId')) document.getElementById('instansiId').value = m.instansi_id || '';
    document.getElementById('gelarDepan').value = m.gelar_depan || '';
    document.getElementById('namaLengkap').value = m.nama_lengkap || '';
    document.getElementById('gelarBelakang').value = m.gelar_belakang || '';
    document.getElementById('kelamin').value = m.kelamin || 'L';
    document.getElementById('status_sdm').value = m.status || 'Y';
    document.getElementById('email_sdm').value = m.user?.email || '';
    document.getElementById('noHp_sdm').value = m.no_hp || '';
    document.querySelector('#modal_manajemen [data-modal-title]').textContent = 'Ubah SDM Manajemen';
    App.openModal('modal_manajemen');
};

window.previewManajemen = async (id) => {
    const res = await fetch(`{{ url('data-manajemen') }}/${id}/preview`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat detail SDM');
        return;
    }
    const m = data.response;
    document.getElementById('preview_manajemen_body').innerHTML = `
        <div class="flex items-center justify-between border-b border-border pb-3">
            <div>
                <div class="font-medium text-base text-mono">${m.namaLengkap || '-'}</div>
                <div class="text-xs text-muted-foreground tabular-nums">${m.noreg || '-'}</div>
            </div>
            <div>${m.status || ''}</div>
        </div>
        <div class="grid grid-cols-2 gap-3 text-xs pt-1">
            <div><span class="text-muted-foreground block">Username</span><span class="font-medium text-foreground">${m.user?.username || '-'}</span></div>
            <div><span class="text-muted-foreground block">Email</span><span class="font-medium text-foreground">${m.user?.email || '-'}</span></div>
            <div><span class="text-muted-foreground block">Jabatan</span><span class="font-medium text-foreground">${m.jabatanNama || '-'}</span></div>
            <div><span class="text-muted-foreground block">Unit Kerja</span><span class="font-medium text-foreground">${m.unitKerjaNama || '-'}</span></div>
            <div><span class="text-muted-foreground block">No. HP</span><span class="font-medium text-foreground tabular-nums">${m.no_hp || '-'}</span></div>
            <div><span class="text-muted-foreground block">Instansi</span><span class="font-medium text-foreground">${m.instansi_manajemen?.nama_instansi || '-'}</span></div>
        </div>
    `;
    App.openModal('modal_preview_manajemen');
};

window.openSubscribeManajemenModal = (id, currentId = '') => {
    document.getElementById('sub_manajemen_id').value = id;
    document.getElementById('selectUpdateSubscribeManajemen').value = currentId || '';
    App.openModal('modal_subscribe_manajemen');
};

window.resetAkunManajemen = async (id) => {
    if (!window.confirm('Reset password akun manajemen ini ke default (12345678)?')) return;
    const res = await fetch('{{ route('data-manajemen.reset') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ id }),
    });
    const data = await res.json();
    App.toast(res.ok ? 'success' : 'error', data.message || 'Status reset akun');
};
</script>
@endpush
