@extends('layouts.app')

@section('title', 'Master Jabatan Pegawai')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Master Jabatan Pegawai" subtitle="Kelola daftar jabatan pegawai per instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openJabatanModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Jabatan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Jabatan" tableId="table_jabatan">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 min-w-[240px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_jabatan">Filter Instansi</label>
                    <select id="filter_instansi_jabatan" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot:filters>
        @endif

        <x-slot:thead>
            <tr>
                <th>Nama Jabatan</th>
                <th>Instansi</th>
                <th>Aktif</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_jabatan" title="Tambah Jabatan" size="max-w-[480px]">
        <form id="form_jabatan" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="jabatan_id" value="" />

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="jabatan_instansiId">Instansi</label>
                    <select id="jabatan_instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaJabatan">Nama Jabatan</label>
                <input type="text" id="namaJabatan" name="namaJabatan" class="kt-input" placeholder="Contoh: Kepala Bagian" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="jabatan_statusData">Status</label>
                <select id="jabatan_statusData" name="statusData" class="kt-select" required>
                    <option value="Y">Aktif</option>
                    <option value="N">Tidak Aktif</option>
                </select>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dt = $('#table_jabatan').DataTable({
        ajax: {
            url: '{{ route('data-pegawai.jabatan.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_jabatan')?.value || '';
            },
        },
        columns: [
            { data: 'namaJabatan', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'statusData', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_instansi_jabatan')?.addEventListener('change', () => dt.ajax.reload());

    const form = document.getElementById('form_jabatan');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('jabatan_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('master-jabatan-pegawai') }}/${id}/update` : '{{ route('data-pegawai.jabatan.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_jabatan',
            modalId: 'modal_jabatan',
        });
    });
});

window.openJabatanModal = () => {
    const form = document.getElementById('form_jabatan');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('jabatan_id').value = '';
    document.querySelector('#modal_jabatan [data-modal-title]').textContent = 'Tambah Jabatan';
    App.openModal('modal_jabatan');
};

window.editJabatan = async (id) => {
    const form = document.getElementById('form_jabatan');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-jabatan-pegawai') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data jabatan');
        return;
    }

    document.getElementById('jabatan_id').value = id;
    document.getElementById('namaJabatan').value = data.response.namaJabatan || '';
    if (document.getElementById('jabatan_instansiId')) {
        document.getElementById('jabatan_instansiId').value = data.response.instansiId || '';
    }
    document.getElementById('jabatan_statusData').value = data.response.statusData || 'Y';
    document.querySelector('#modal_jabatan [data-modal-title]').textContent = 'Ubah Jabatan';
    App.openModal('modal_jabatan');
};
</script>
@endpush
