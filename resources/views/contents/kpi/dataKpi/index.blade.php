@extends('layouts.app')

@section('title', 'Data KPI')

@section('content')
    @php
        $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
    @endphp

    <x-page-header title="Data KPI" subtitle="Kelola target indikator kinerja utama, bobot, skor pencapaian, dan ekspor laporan">
        <x-slot:actions>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportKpi('excel')">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </button>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="exportKpi('pdf')">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </button>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openKpiModal()">
                <i class="ki-filled ki-plus text-sm"></i>
                Tambah KPI
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6">
        @livewire('kpi.rangkuman-kpi')
    </div>

    <x-datatable-card title="Daftar Key Performance Indicator" tableId="table_data_kpi">
        <x-slot:filters>
            @if($isAdmin)
                <div class="flex flex-col gap-1 min-w-[220px]">
                    <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_instansi">Instansi</label>
                    <select id="filter_kpi_instansi" class="kt-select kt-select-sm">
                        <option value="">Semua Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="flex flex-col gap-1 min-w-[140px]">
                <label class="text-xs font-medium text-secondary-foreground" for="filter_kpi_tahun">Tahun</label>
                <select id="filter_kpi_tahun" class="kt-select kt-select-sm">
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Nama KPI</th>
                <th>Target</th>
                <th>Bobot</th>
                <th>Skor</th>
                <th>Skor Akhir</th>
                <th>Tahun</th>
                <th>Instansi</th>
                <th>Detail</th>
                <th class="w-[100px]">Aksi</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>

    <x-modal id="modal_data_kpi" title="Tambah Data KPI" size="max-w-[580px]">
        <form id="form_data_kpi" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="data_kpi_id" value="" />

            @if($isAdmin)
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpi_instansiId">Instansi</label>
                    <select id="kpi_instansiId" name="instansiId" class="kt-select" required>
                        <option value="">Pilih Instansi</option>
                        @foreach($instansi as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_namaKpi">Nama KPI</label>
                <input type="text" id="kpi_namaKpi" name="namaKpi" class="kt-input" placeholder="Masukkan nama indikator KPI" required />
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpi_pembanding">Pembanding</label>
                    <select id="kpi_pembanding" name="pembandingKpi" class="kt-select" required>
                        @foreach($pembandingKpi as $p)
                            <option value="{{ $p['id'] }}">{{ $p['code'] }} ({{ $p['view'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpi_target">Target</label>
                    <input type="number" step="any" id="kpi_target" name="targetKpi" class="kt-input tabular-nums" placeholder="100" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpi_unit">Satuan</label>
                    <select id="kpi_unit" name="unitPengukuran" class="kt-select" required>
                        @foreach($unitPengukuran as $u)
                            <option value="{{ $u['id'] }}">{{ $u['view'] }} ({{ $u['code'] }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpi_bobot">Bobot (%)</label>
                    <input type="number" step="any" id="kpi_bobot" name="bobotKpi" class="kt-input tabular-nums" placeholder="Contoh: 20" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="kpi_tahun">Tahun</label>
                    <select id="kpi_tahun" name="tahunKpi" class="kt-select" required>
                        @foreach($tahun as $th)
                            <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>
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
const syncRangkumanKpi = () => {
    const instansi = document.getElementById('filter_kpi_instansi')?.value || 'null';
    const tahun = document.getElementById('filter_kpi_tahun')?.value || '{{ date('Y') }}';
    if (window.Livewire) {
        window.Livewire.dispatch('updateData', { data: { instansi, tahun } });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const dt = $('#table_data_kpi').DataTable({
        ajax: {
            url: '{{ route('data-kpi.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_kpi_instansi')?.value || '';
                d.tahun = document.getElementById('filter_kpi_tahun')?.value || '';
            },
        },
        columns: [
            { data: 'namaKpi', name: 'nama' },
            { data: 'targetKpi', name: 'target', orderable: false, searchable: false },
            { data: 'bobotKpi', name: 'bobot', searchable: false },
            { data: 'skorKpi', name: 'skor' },
            { data: 'skorAkhirKpi', name: 'skor_akhir' },
            { data: 'tahunKpi', name: 'tahun' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'detailKpi', name: 'detailKpi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const onFilterChange = () => {
        dt.ajax.reload();
        syncRangkumanKpi();
    };
    document.getElementById('filter_kpi_instansi')?.addEventListener('change', onFilterChange);
    document.getElementById('filter_kpi_tahun')?.addEventListener('change', onFilterChange);

    const form = document.getElementById('form_data_kpi');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('data_kpi_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('data-kpi') }}/${id}/update` : '{{ route('data-kpi.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_data_kpi',
            modalId: 'modal_data_kpi',
            onSuccess: () => syncRangkumanKpi(),
        });
    });
});

window.openKpiModal = () => {
    const form = document.getElementById('form_data_kpi');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('data_kpi_id').value = '';
    document.getElementById('kpi_tahun').value = document.getElementById('filter_kpi_tahun')?.value || '{{ date('Y') }}';
    document.querySelector('#modal_data_kpi [data-modal-title]').textContent = 'Tambah Data KPI';
    App.openModal('modal_data_kpi');
};

window.editDataKpi = async (id) => {
    const form = document.getElementById('form_data_kpi');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('data-kpi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data KPI');
        return;
    }

    const k = data.response;
    document.getElementById('data_kpi_id').value = id;
    if (document.getElementById('kpi_instansiId')) document.getElementById('kpi_instansiId').value = k.instansiId || '';
    document.getElementById('kpi_namaKpi').value = k.namaKpi || '';
    document.getElementById('kpi_pembanding').value = k.pembandingKpi || 1;
    document.getElementById('kpi_target').value = k.targetKpi ?? '';
    document.getElementById('kpi_unit').value = k.unitPengukuran || 1;
    document.getElementById('kpi_bobot').value = k.bobotKpi ?? '';
    document.getElementById('kpi_tahun').value = k.tahunKpi || '{{ date('Y') }}';
    document.querySelector('#modal_data_kpi [data-modal-title]').textContent = 'Ubah Data KPI';
    App.openModal('modal_data_kpi');
};

window.exportKpi = (type) => {
    const params = new URLSearchParams({
        instansiId: document.getElementById('filter_kpi_instansi')?.value || '',
        tahun: document.getElementById('filter_kpi_tahun')?.value || '',
    });
    const base = type === 'pdf' ? '{{ route('data-kpi.export-pdf') }}' : '{{ route('data-kpi.export-excel') }}';
    window.open(`${base}?${params.toString()}`, '_blank');
};
</script>
@endpush
