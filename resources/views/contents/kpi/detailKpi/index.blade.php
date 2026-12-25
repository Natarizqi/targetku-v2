@extends('layouts.app')

@section('title', 'Detail KPI')

@section('content')
    @if($kpi)
        @php
            $judulKpi = $kpi->namaKpi ? $kpi->namaKpi->nama : $kpi->nama;
        @endphp

        <x-page-header :title="$judulKpi" :subtitle="'Tahun ' . $kpi->tahun . ' · Target ' . ($kpi->pembanding_kpi ?? '') . ' ' . $kpi->target . ' ' . ($kpi->pengukuran_kpi ?? '') . ' · Bobot ' . $kpi->bobot . '%'">
            <x-slot:actions>
                <a href="{{ route('data-kpi.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-left text-xs"></i>
                    Kembali
                </a>
                <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="openHasilKpiModal()">
                    <i class="ki-filled ki-notepad-edit text-sm"></i>
                    Input Realisasi &amp; Skor
                </button>
                <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openAddProkerKpiModal()">
                    <i class="ki-filled ki-plus text-sm"></i>
                    Hubungkan Program Kerja
                </button>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
            <div class="lg:col-span-5">
                @livewire('kpi.hasil-kpi', ['kpiId' => $kpi->id])
            </div>
            <div class="lg:col-span-7">
                @livewire('kpi.detail-program-kerja', ['kpiId' => $kpi->id])
            </div>
        </div>

        <x-datatable-card title="Program Kerja Terkait KPI" tableId="table_kpi_proker">
            <x-slot:thead>
                <tr>
                    <th>Nama Program Kerja</th>
                    <th>Leader</th>
                    <th class="w-[80px]">Aksi</th>
                </tr>
            </x-slot:thead>
        </x-datatable-card>

        {{-- Modal Input Realisasi & Skor --}}
        <x-modal id="modal_hasil_kpi" title="Input Realisasi & Skor KPI" size="max-w-[460px]">
            <form id="form_hasil_kpi" class="flex flex-col gap-4">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="realisasiKpi">Realisasi</label>
                    <input type="number" step="any" id="realisasiKpi" name="realisasiKpi" class="kt-input tabular-nums" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="skorKpi">Skor (0–100)</label>
                    <input type="number" step="any" id="skorKpi" name="skorKpi" class="kt-input tabular-nums" required />
                </div>
                <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                    <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
                </div>
            </form>
        </x-modal>

        {{-- Modal Hubungkan Program Kerja --}}
        <x-modal id="modal_add_proker_kpi" title="Hubungkan Program Kerja" size="max-w-[500px]">
            <form id="form_add_proker_kpi" class="flex flex-col gap-4">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="search_proker_kpi">Cari Program Kerja</label>
                    <div class="flex gap-2">
                        <input type="text" id="search_proker_kpi" class="kt-input kt-input-sm" placeholder="Ketik nama program kerja..." />
                        <button type="button" id="btn_search_proker_kpi" class="kt-btn kt-btn-outline kt-btn-sm shrink-0">Cari</button>
                    </div>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="select_proker_kpi">Pilih Program Kerja</label>
                    <select id="select_proker_kpi" name="programKerja" class="kt-select" required>
                        <option value="">Pilih Program Kerja</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
                    <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Tambahkan</button>
                </div>
            </form>
        </x-modal>
    @else
        <x-empty-state title="Data KPI tidak ditemukan" />
    @endif
@endsection

@if($kpi)
@push('scripts')
<script>
const KPI_ID = {{ $kpi->id }};

const loadAvailableProker = async (search = '') => {
    const select = document.getElementById('select_proker_kpi');
    select.innerHTML = '<option value="">Memuat...</option>';
    const res = await fetch('{{ route('data-kpi.list-program-kerja.show') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ search }),
    });
    const data = await res.json();
    select.innerHTML = '<option value="">Pilih Program Kerja</option>';
    (data.response || []).forEach((p) => {
        const opt = document.createElement('option');
        opt.value = p.id;
        opt.textContent = p.name;
        select.appendChild(opt);
    });
};

document.addEventListener('DOMContentLoaded', () => {
    $('#table_kpi_proker').DataTable({
        ajax: {
            url: '{{ route('data-kpi.list-program-kerja.datatable', $kpi->id) }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaProgramKerja', name: 'nama_program_kerja' },
            { data: 'leaderProgramKerja', name: 'leaderProgramKerja', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('form_hasil_kpi').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('data-kpi.detail.update', $kpi->id) }}',
            method: 'PUT',
            modalId: 'modal_hasil_kpi',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });

    document.getElementById('btn_search_proker_kpi').addEventListener('click', () => {
        loadAvailableProker(document.getElementById('search_proker_kpi').value);
    });

    document.getElementById('form_add_proker_kpi').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('data-kpi.program-kerja.store', $kpi->id) }}',
            method: 'POST',
            tableSelector: '#table_kpi_proker',
            modalId: 'modal_add_proker_kpi',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});

window.openHasilKpiModal = async () => {
    const res = await fetch('{{ route('data-kpi.detail.edit', $kpi->id) }}', { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (res.ok && data.response) {
        document.getElementById('realisasiKpi').value = data.response.realisasiKpi ?? '';
        document.getElementById('skorKpi').value = data.response.skorKpi ?? '';
    }
    App.openModal('modal_hasil_kpi');
};

window.openAddProkerKpiModal = async () => {
    await loadAvailableProker('');
    App.openModal('modal_add_proker_kpi');
};

window.detachProkerKpi = (prokerId) => {
    App.confirmDelete(`{{ url('data-kpi') }}/${KPI_ID}/program-kerja/${prokerId}/destroy`, {
        title: 'Lepas Program Kerja dari KPI?',
        tableSelector: '#table_kpi_proker',
        onSuccess: () => {
            if (window.Livewire) window.Livewire.dispatch('updateData');
        },
    });
};
</script>
@endpush
@endif
