@extends('layouts.app')

@section('title', 'Laporan Program Kerja')

@section('content')
    <x-page-header title="Laporan Program Kerja"
                   subtitle="Evaluasi progres pelaksanaan, realisasi anggaran, dan distribusi bulanan program kerja">
        <x-slot:actions>
            <a href="{{ route('program-kerja.laporan-by-program-kerja.export-excel', ['tanggal' => $tanggal]) }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a href="{{ route('program-kerja.laporan-by-program-kerja.export-pdf', ['tanggal' => $tanggal]) }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Filter Periode --}}
    <div class="kt-card p-4 mb-5">
        <form method="GET" action="{{ route('program-kerja.laporan-by-program-kerja.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div class="flex-1 max-w-sm">
                <label class="kt-form-label" for="filter_tanggal_proker">Periode Tanggal (dd/mm/yyyy - dd/mm/yyyy)</label>
                <input type="text"
                       id="filter_tanggal_proker"
                       name="tanggal"
                       value="{{ $tanggal }}"
                       class="kt-input w-full tabular-nums"
                       placeholder="01/01/2026 - 31/12/2026" />
            </div>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">
                <i class="ki-filled ki-filter text-sm"></i>
                Terapkan Periode
            </button>
        </form>
    </div>

    {{-- KPI Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <x-stat-card label="Total Program Kerja"
                     :value="$rangkumanProgramKerja['totalProgramKerja'] ?? 0"
                     :meta="($rangkumanProgramKerja['selesai'] ?? 0) . ' selesai · ' . ($rangkumanProgramKerja['progress'] ?? 0) . '%'"
                     accent />
        <x-stat-card label="Total Anggaran"
                     :value="$totalBiaya['biayaTotal'] ?? 'Rp 0,00'"
                     :meta="'Serapan ' . ($presentasePenggunaanBiaya ?? 0) . '% (' . ($rangkumanSemuaPekerjaan['totalBiayaDigunakan'] ?? 'Rp 0,00') . ')'" />
        <x-stat-card label="Total Pekerjaan"
                     :value="$rangkumanSemuaPekerjaan['totalPekerjaan'] ?? 0"
                     :meta="($rangkumanSemuaPekerjaan['totalPekerjaanSelesai'] ?? 0) . ' selesai (' . ($presentasePekerjaanSelesai ?? 0) . '%)'" />
        <x-stat-card label="Rata-rata Durasi"
                     :value="($waktuSemuaProgramKerja['rataWaktu'] ?? 0) . ' Hari'"
                     :meta="'Tercepat ' . ($waktuSemuaProgramKerja['palingCepat'] ?? 0) . ' hr · Terlama ' . ($waktuSemuaProgramKerja['terlama'] ?? 0) . ' hr'" />
    </div>

    {{-- Distribusi Bulanan --}}
    @php
        $bulanMap = [
            'Jan' => (int) ($prokerByMulaiPerBulan->Januari ?? 0),
            'Feb' => (int) ($prokerByMulaiPerBulan->Februari ?? 0),
            'Mar' => (int) ($prokerByMulaiPerBulan->Maret ?? 0),
            'Apr' => (int) ($prokerByMulaiPerBulan->April ?? 0),
            'Mei' => (int) ($prokerByMulaiPerBulan->Mei ?? 0),
            'Jun' => (int) ($prokerByMulaiPerBulan->Juni ?? 0),
            'Jul' => (int) ($prokerByMulaiPerBulan->Juli ?? 0),
            'Agu' => (int) ($prokerByMulaiPerBulan->Agustus ?? 0),
            'Sep' => (int) ($prokerByMulaiPerBulan->September ?? 0),
            'Okt' => (int) ($prokerByMulaiPerBulan->Oktober ?? 0),
            'Nov' => (int) ($prokerByMulaiPerBulan->November ?? 0),
            'Des' => (int) ($prokerByMulaiPerBulan->Desember ?? 0),
        ];
        $maxBulan = max(1, max($bulanMap));
    @endphp
    <x-card title="Distribusi Mulai Program Kerja" subtitle="Tahun {{ $filterTanggal['tahun'] ?? date('Y') }}" class="mb-5">
        <div class="grid grid-cols-6 sm:grid-cols-12 gap-2 items-end h-32 pt-4">
            @foreach($bulanMap as $label => $count)
                @php $barH = $count > 0 ? max(12, round(($count / $maxBulan) * 100)) : 4; @endphp
                <div class="flex flex-col items-center justify-end gap-1.5 h-full">
                    <span class="text-[11px] font-medium text-foreground tabular-nums">{{ $count }}</span>
                    <div class="w-full max-w-[28px] rounded-t {{ $count > 0 ? 'bg-primary' : 'bg-muted' }}"
                         style="height: {{ $barH }}%"></div>
                    <span class="text-[11px] text-muted-foreground">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </x-card>

    {{-- DataTable --}}
    <x-datatable-card title="Daftar Laporan Program Kerja" table-id="laporan-program-kerja-table">
        <x-slot:thead>
            <tr>
                <th>Program Kerja</th>
                <th>Waktu</th>
                <th>KPI Terkait</th>
                <th>Anggaran & Realisasi</th>
                <th>Progres Pekerjaan</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#laporan-program-kerja-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('program-kerja.laporan-program-kerja.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() },
                data: function (d) {
                    d.filterBatasWaktu = $('#filter_tanggal_proker').val();
                }
            },
            columns: [
                { data: 'namaProgramKerja', name: 'nama_program_kerja' },
                { data: 'batasWaktu', name: 'batas_waktu' },
                { data: 'dataKpi', name: 'dataKpi', orderable: false, searchable: false },
                { data: 'biaya', name: 'biaya', orderable: false, searchable: false },
                { data: 'pekerjaanProker', name: 'pekerjaanProker', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
