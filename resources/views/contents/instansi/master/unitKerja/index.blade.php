@extends('layouts.app')

@section('title', 'Master Unit Kerja')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Master Unit Kerja" subtitle="Kelola daftar unit kerja atau divisi per instansi">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openUnitKerjaModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Unit Kerja
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Unit Kerja" tableId="table_unit_kerja">
        @if($isAdmin)
            <x-slot:filters>
                <div class="flex flex-col gap-1 min-w-[240px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_instansi_unit">Filter Instansi</label>
                    <select id="filter_instansi_unit" class="kt-select kt-select-sm">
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
                <th>Nama Unit Kerja</th>
                <th>Instansi</th>
                <th>Aktif</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_unit_kerja" title="Tambah Unit Kerja" size="max-w-[480px]">
        <form id="form_unit_kerja" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="unit_kerja_id" value="" />

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="unit_instansiId">Instansi</label>
                    <select id="unit_instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaUnitKerja">Nama Unit Kerja</label>
                <input type="text" id="namaUnitKerja" name="namaUnitKerja" class="kt-input" placeholder="Contoh: Bidang Perencanaan" required />
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="unit_statusData">Status</label>
                <select id="unit_statusData" name="statusData" class="kt-select" required>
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
    const dt = $('#table_unit_kerja').DataTable({
        ajax: {
            url: '{{ route('data-pegawai.unit-kerja.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_unit')?.value || '';
            },
        },
        columns: [
            { data: 'namaUnitKerja', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'statusData', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_instansi_unit')?.addEventListener('change', () => dt.ajax.reload());

    const form = document.getElementById('form_unit_kerja');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('unit_kerja_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('master-unit-kerja') }}/${id}/update` : '{{ route('data-pegawai.unit-kerja.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_unit_kerja',
            modalId: 'modal_unit_kerja',
        });
    });
});

window.openUnitKerjaModal = () => {
    const form = document.getElementById('form_unit_kerja');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('unit_kerja_id').value = '';
    document.querySelector('#modal_unit_kerja [data-modal-title]').textContent = 'Tambah Unit Kerja';
    App.openModal('modal_unit_kerja');
};

window.editUnitKerja = async (id) => {
    const form = document.getElementById('form_unit_kerja');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-unit-kerja') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data unit kerja');
        return;
    }

    document.getElementById('unit_kerja_id').value = id;
    document.getElementById('namaUnitKerja').value = data.response.namaUnitKerja || '';
    if (document.getElementById('unit_instansiId')) {
        document.getElementById('unit_instansiId').value = data.response.instansiId || '';
    }
    document.getElementById('unit_statusData').value = data.response.statusData || 'Y';
    document.querySelector('#modal_unit_kerja [data-modal-title]').textContent = 'Ubah Unit Kerja';
    App.openModal('modal_unit_kerja');
};
</script>
@endpush
