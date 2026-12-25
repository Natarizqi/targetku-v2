@extends('layouts.app')

@section('title', 'KPI Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <x-datatable-card title="KPI Terhubung ke Program Kerja" tableId="table_kpi_proker_tab">
        <x-slot:toolbar>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openKpiProkerModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah KPI
            </button>
        </x-slot:toolbar>

        <x-slot:thead>
            <tr>
                <th>Nama KPI</th>
                <th>Target</th>
                <th>Bobot</th>
                <th>Skor</th>
                <th>Skor Akhir</th>
                <th>Pekerjaan</th>
                <th>Detail</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_kpi_proker" title="Tambah KPI Program Kerja" size="max-w-[560px]">
        <form id="form_kpi_proker" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="kpi_proker_id" value="" />

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kp_namaKpi">Nama KPI</label>
                <input type="text" id="kp_namaKpi" name="namaKpi" class="kt-input" placeholder="Nama indikator KPI" required />
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kp_pembanding">Pembanding</label>
                    <select id="kp_pembanding" name="pembandingKpi" class="kt-select" required>
                        @foreach($pembandingKpi as $p)
                            <option value="{{ $p['id'] }}">{{ $p['code'] }} ({{ $p['view'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kp_target">Target</label>
                    <input type="number" step="any" id="kp_target" name="targetKpi" class="kt-input tabular-nums" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kp_unit">Satuan</label>
                    <select id="kp_unit" name="unitPengukuran" class="kt-select" required>
                        @foreach($unitPengukuran as $u)
                            <option value="{{ $u['id'] }}">{{ $u['view'] }} ({{ $u['code'] }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kp_bobot">Bobot (%)</label>
                <input type="number" step="any" id="kp_bobot" name="bobotKpi" class="kt-input tabular-nums" required />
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
const PROKER_ID = {{ $programKerja->id }};

document.addEventListener('DOMContentLoaded', () => {
    $('#table_kpi_proker_tab').DataTable({
        ajax: {
            url: '{{ route('program-kerja.kpi.datatable', $programKerja->id) }}',
            type: 'POST',
            data: (d) => { d.tahun = '{{ $tahunProker }}'; },
        },
        columns: [
            { data: 'namaKpi', name: 'nama' },
            { data: 'targetKpi', name: 'target', orderable: false, searchable: false },
            { data: 'bobotKpi', name: 'bobot', searchable: false },
            { data: 'skorKpi', name: 'skor' },
            { data: 'skorAkhirKpi', name: 'skor_akhir' },
            { data: 'jumlahPekerjaan', name: 'jumlahPekerjaan', searchable: false },
            { data: 'detailKpi', name: 'detailKpi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('form_kpi_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('kpi_proker_id').value;
        await App.submitAjaxForm(e.target, {
            url: id
                ? `{{ url('program-kerja') }}/${PROKER_ID}/kpi/${id}/update`
                : '{{ route('program-kerja.kpi.store', $programKerja->id) }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_kpi_proker_tab',
            modalId: 'modal_kpi_proker',
        });
    });
});

window.openKpiProkerModal = () => {
    const f = document.getElementById('form_kpi_proker');
    f.reset(); App.clearFormErrors(f);
    document.getElementById('kpi_proker_id').value = '';
    document.querySelector('#modal_kpi_proker [data-modal-title]').textContent = 'Tambah KPI Program Kerja';
    App.openModal('modal_kpi_proker');
};

window.editKpiProker = async (id) => {
    const res = await fetch(`{{ url('program-kerja') }}/${PROKER_ID}/kpi/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) return App.toast('error', data.message || 'Gagal memuat KPI');
    const k = data.response;
    document.getElementById('kpi_proker_id').value = id;
    document.getElementById('kp_namaKpi').value = k.namaKpi || '';
    document.getElementById('kp_pembanding').value = k.pembandingKpi || 1;
    document.getElementById('kp_target').value = k.targetKpi ?? '';
    document.getElementById('kp_unit').value = k.unitPengukuran || 1;
    document.getElementById('kp_bobot').value = k.bobotKpi ?? '';
    document.querySelector('#modal_kpi_proker [data-modal-title]').textContent = 'Ubah KPI Program Kerja';
    App.openModal('modal_kpi_proker');
};
</script>
@endpush
