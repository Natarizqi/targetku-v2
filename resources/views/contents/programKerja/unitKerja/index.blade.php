@extends('layouts.app')

@section('title', 'Unit Kerja Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <x-datatable-card title="Unit Kerja Terlibat" tableId="table_unit_kerja_proker">
        <x-slot:toolbar>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openUnitKerjaProkerModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah Unit Kerja
            </button>
        </x-slot:toolbar>

        <x-slot:thead>
            <tr>
                <th>Nama Unit Kerja</th>
                <th class="w-[80px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_unit_kerja_proker" title="Tambahkan Unit Kerja" size="max-w-[460px]">
        <form id="form_unit_kerja_proker" class="flex flex-col gap-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="listUnitKerja">Pilih Unit Kerja</label>
                <select id="listUnitKerja" name="listUnitKerja" class="kt-select" required>
                    <option value="">Pilih Unit Kerja</option>
                </select>
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Tambahkan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#table_unit_kerja_proker').DataTable({
        ajax: { url: '{{ route('program-kerja.unit-kerja.datatable', $programKerja->id) }}', type: 'POST' },
        columns: [
            { data: 'namaUnitKerja', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('form_unit_kerja_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.unit-kerja.store', $programKerja->id) }}',
            method: 'POST',
            tableSelector: '#table_unit_kerja_proker',
            modalId: 'modal_unit_kerja_proker',
        });
    });
});

window.openUnitKerjaProkerModal = async () => {
    const select = document.getElementById('listUnitKerja');
    select.innerHTML = '<option value="">Memuat...</option>';
    try {
        const res = await fetch('{{ route('data-pegawai.unit-kerja-list.show') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ search: '', page: 1 }),
        });
        const data = await res.json();
        select.innerHTML = '<option value="">Pilih Unit Kerja</option>';
        (data?.response?.data || []).forEach((u) => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.nama;
            select.appendChild(opt);
        });
    } catch {
        select.innerHTML = '<option value="">Pilih Unit Kerja</option>';
    }
    App.openModal('modal_unit_kerja_proker');
};
</script>
@endpush
