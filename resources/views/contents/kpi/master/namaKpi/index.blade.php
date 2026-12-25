@extends('layouts.app')

@section('title', 'Master Nama KPI')

@section('content')
    <x-page-header :title="'Master Nama KPI — ' . $areaKinerjaUtama->nama" subtitle="Daftar nama indikator kinerja di bawah area kinerja utama terpilih">
        <x-slot:actions>
            <a href="{{ route('area-kinerja-utama.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-left text-xs"></i>
                Kembali
            </a>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openNamaKpiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Nama KPI
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Daftar Nama KPI" tableId="table_nama_kpi">
        <x-slot:thead>
            <tr>
                <th>Nama KPI</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_nama_kpi" title="Tambah Nama KPI" size="max-w-[460px]">
        <form id="form_nama_kpi" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="nama_kpi_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaKpiInput">Nama KPI</label>
                <input type="text" id="namaKpiInput" name="namaKpi" class="kt-input" placeholder="Contoh: Indeks Kepuasan Layanan" required />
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
const AKU_ID = {{ $areaKinerjaUtama->id }};

document.addEventListener('DOMContentLoaded', () => {
    $('#table_nama_kpi').DataTable({
        ajax: {
            url: '{{ route('area-kinerja-utama.nama-kpi.datatable', $areaKinerjaUtama->id) }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaKpi', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const form = document.getElementById('form_nama_kpi');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('nama_kpi_id').value;
        await App.submitAjaxForm(form, {
            url: id
                ? `{{ url('master-area-kinerja-utama') }}/${AKU_ID}/nama-kpi/${id}/update`
                : '{{ route('area-kinerja-utama.nama-kpi.store', $areaKinerjaUtama->id) }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_nama_kpi',
            modalId: 'modal_nama_kpi',
        });
    });
});

window.openNamaKpiModal = () => {
    const form = document.getElementById('form_nama_kpi');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('nama_kpi_id').value = '';
    document.querySelector('#modal_nama_kpi [data-modal-title]').textContent = 'Tambah Nama KPI';
    App.openModal('modal_nama_kpi');
};

window.editNamaKpi = async (id) => {
    const form = document.getElementById('form_nama_kpi');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('master-area-kinerja-utama') }}/${AKU_ID}/nama-kpi/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }
    document.getElementById('nama_kpi_id').value = id;
    document.getElementById('namaKpiInput').value = data.response.namaKpi || '';
    document.querySelector('#modal_nama_kpi [data-modal-title]').textContent = 'Ubah Nama KPI';
    App.openModal('modal_nama_kpi');
};
</script>
@endpush
