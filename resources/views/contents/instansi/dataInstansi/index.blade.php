@extends('layouts.app')

@section('title', 'Data Instansi')

@section('content')
    <x-page-header title="Data Instansi" subtitle="Kelola instansi terdaftar, verifikasi registrasi, paket subscribe, dan akun administrator instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openInstansiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Instansi
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Instansi" tableId="table_instansi">
        <x-slot:thead>
            <tr>
                <th>Nama Instansi</th>
                <th>Kode</th>
                <th>Kontak</th>
                <th>Status</th>
                <th>Subscribe</th>
                <th class="w-[140px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    {{-- Modal Create / Edit Instansi --}}
    <x-modal id="modal_instansi" title="Tambah Instansi" size="max-w-[600px]">
        <form id="form_instansi" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="instansi_id" value="" />

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="namaInstansi">Nama Instansi</label>
                    <input type="text" id="namaInstansi" name="namaInstansi" class="kt-input" placeholder="Nama instansi" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kodeInstansi">Kode Instansi</label>
                    <input type="text" id="kodeInstansi" name="kodeInstansi" class="kt-input" placeholder="Contoh: RSUD01-" />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="telepon">Telepon</label>
                    <input type="text" id="telepon" name="telepon" class="kt-input" placeholder="08xxxxxxxxxx" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="email">Email</label>
                    <input type="email" id="email" name="email" class="kt-input" placeholder="admin@instansi.id" required />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" class="kt-textarea" placeholder="Alamat lengkap instansi"></textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="status">Status Aktif</label>
                    <select id="status" name="status" class="kt-select" required>
                        @foreach($status as $st)
                            <option value="{{ $st['kode'] }}">{{ $st['ket'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5" id="instansi_status_reg_wrap">
                    <label class="kt-form-label text-sm" for="statusReg">Status Registrasi</label>
                    <select id="statusReg" name="statusReg" class="kt-select">
                        @foreach($statusReg as $sr)
                            <option value="{{ $sr['value'] }}">{{ $sr['text'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="instansi_akun_fields" class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-border">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="instansi_username">Username Login</label>
                    <input type="text" id="instansi_username" name="username" class="kt-input" placeholder="Username instansi" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="instansi_password">Password</label>
                    <input type="password" id="instansi_password" name="password" class="kt-input" placeholder="Minimal 8 karakter" />
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Update Subscribe --}}
    <x-modal id="modal_instansi_subscribe" title="Atur Paket Subscribe" size="max-w-[460px]">
        <form id="form_instansi_subscribe" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="sub_instansi_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="selectUpdateSubscribe">Pilih Paket Subscribe</label>
                <select id="selectUpdateSubscribe" name="selectUpdateSubscribe" class="kt-select" required>
                    <option value="">Pilih Paket</option>
                    @foreach($paketSubscribe as $paket)
                        <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->lama_masa_subscribe }} hari)</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui Subscribe</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Akun User Instansi --}}
    <x-modal id="modal_instansi_akun" title="Akun User Instansi" size="max-w-[480px]">
        <form id="form_instansi_akun" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="akun_instansi_id" value="" />

            <div class="rounded-lg border border-border bg-muted/30 p-3.5 text-xs flex flex-col gap-1" id="akun_instansi_info"></div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="akun_username">Username</label>
                <input type="text" id="akun_username" name="username" class="kt-input" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="akun_password">Password Baru (opsional)</label>
                <input type="password" id="akun_password" name="password" class="kt-input" placeholder="Kosongkan jika tidak ingin mengubah" />
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Akun</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#table_instansi').DataTable({
        ajax: {
            url: '{{ route('data-instansi.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaInstansi', name: 'nama_instansi' },
            { data: 'kodeInstansi', name: 'kode_instansi' },
            { data: 'telpEmail', name: 'email', orderable: false },
            { data: 'ketStatus', name: 'status' },
            { data: 'subscribe', name: 'subscribe', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const form = document.getElementById('form_instansi');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('instansi_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-instansi') }}/${id}/update` : '{{ route('data-instansi.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi',
        });
    });

    const formSub = document.getElementById('form_instansi_subscribe');
    formSub.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('sub_instansi_id').value;
        await App.submitAjaxForm(formSub, {
            url: `{{ url('data-instansi') }}/${id}/update`,
            method: 'PUT',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi_subscribe',
        });
    });

    const formAkun = document.getElementById('form_instansi_akun');
    formAkun.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('akun_instansi_id').value;
        await App.submitAjaxForm(formAkun, {
            url: `{{ url('data-instansi') }}/${id}/update/akun-user`,
            method: 'PUT',
            tableSelector: '#table_instansi',
            modalId: 'modal_instansi_akun',
        });
    });
});

window.openInstansiModal = () => {
    const form = document.getElementById('form_instansi');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('instansi_id').value = '';
    document.getElementById('instansi_akun_fields').classList.remove('hidden');
    document.getElementById('instansi_status_reg_wrap').classList.remove('hidden');
    document.querySelector('#modal_instansi [data-modal-title]').textContent = 'Tambah Instansi';
    App.openModal('modal_instansi');
};

window.editInstansi = async (id) => {
    const form = document.getElementById('form_instansi');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-instansi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data instansi');
        return;
    }

    const d = data.response;
    document.getElementById('instansi_id').value = d.id;
    document.getElementById('namaInstansi').value = d.nama_instansi || '';
    document.getElementById('kodeInstansi').value = d.kode_instansi || '';
    document.getElementById('telepon').value = d.telepon || '';
    document.getElementById('email').value = d.email || '';
    document.getElementById('alamat').value = d.alamat || '';
    document.getElementById('status').value = d.status || 'Y';
    document.getElementById('instansi_akun_fields').classList.add('hidden');
    document.getElementById('instansi_status_reg_wrap').classList.add('hidden');
    document.querySelector('#modal_instansi [data-modal-title]').textContent = 'Ubah Data Instansi';
    App.openModal('modal_instansi');
};

window.openInstansiSubscribeModal = (id, currentSubId = '') => {
    document.getElementById('sub_instansi_id').value = id;
    document.getElementById('selectUpdateSubscribe').value = currentSubId || '';
    App.openModal('modal_instansi_subscribe');
};

window.editAkunInstansi = async (id) => {
    const form = document.getElementById('form_instansi_akun');
    form.reset();
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-instansi') }}/${id}/edit/akun-user`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat akun instansi');
        return;
    }

    const r = data.response;
    document.getElementById('akun_instansi_id').value = id;
    document.getElementById('akun_username').value = r.user?.username || '';
    document.getElementById('akun_instansi_info').innerHTML = `
        <div class="font-medium text-foreground">${r.datainstansi?.nama_instansi || '-'}</div>
        <div class="text-muted-foreground">Status Registrasi: ${r.statusReg?.text || '-'} · Masa Aktif: ${r.datainstansi?.expired_date || '-'}</div>
    `;
    App.openModal('modal_instansi_akun');
};
</script>
@endpush
