@extends('layouts.app')

@section('title', 'Laporan KPI')

@section('content')
    <x-page-header title="Laporan Pencapaian KPI"
                   subtitle="Monitoring progres program kerja dan realisasi anggaran berdasarkan indikator KPI">
        <x-slot:actions>
            <a id="btn_export_kpi_excel"
               href="{{ route('program-kerja.laporan-by-kpi.export-excel') }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-file-down text-sm"></i>
                Excel
            </a>
            <a id="btn_export_kpi_pdf"
               href="{{ route('program-kerja.laporan-by-kpi.export-pdf') }}"
               class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-printer text-sm"></i>
                PDF
            </a>
        </x-slot:actions>
    </x-page-header>

    <x-datatable-card title="Rekapitulasi Laporan KPI" table-id="laporan-kpi-table">
        <x-slot:filters>
            <div class="w-full sm:w-64">
                <label class="kt-form-label" for="filter_kpi_instansi">Instansi</label>
                <select id="filter_kpi_instansi" class="kt-select w-full">
                    <option value="">Semua Instansi</option>
                    @foreach($instansi as $ins)
                        <option value="{{ $ins->id }}">{{ $ins->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-40">
                <label class="kt-form-label" for="filter_kpi_tahun">Tahun</label>
                <select id="filter_kpi_tahun" class="kt-select w-full tabular-nums">
                    <option value="">Semua Tahun</option>
                    @foreach($tahun as $t)
                        <option value="{{ $t }}" @selected($t == date('Y'))>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
        </x-slot:filters>

        <x-slot:thead>
            <tr>
                <th>Area Kinerja Utama</th>
                <th>Nama KPI</th>
                <th>Progres Program Kerja</th>
                <th>Penggunaan Anggaran</th>
            </tr>
        </x-slot:thead>
    </x-datatable-card>
@endsection

@push('scripts')
<script>
    $(function () {
        const excelBase = "{{ route('program-kerja.laporan-by-kpi.export-excel') }}";
        const pdfBase = "{{ route('program-kerja.laporan-by-kpi.export-pdf') }}";

        function syncExportLinks() {
            const params = new URLSearchParams();
            const ins = $('#filter_kpi_instansi').val();
            const thn = $('#filter_kpi_tahun').val();
            if (ins) params.set('instansiId', ins);
            if (thn) params.set('tahun', thn);
            const qs = params.toString() ? '?' + params.toString() : '';
            $('#btn_export_kpi_excel').attr('href', excelBase + qs);
            $('#btn_export_kpi_pdf').attr('href', pdfBase + qs);
        }

        const table = $('#laporan-kpi-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('program-kerja.laporan-kpi.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() },
                data: function (d) {
                    d.instansiId = $('#filter_kpi_instansi').val();
                    d.tahun = $('#filter_kpi_tahun').val();
                }
            },
            columns: [
                { data: 'areaKinerja', name: 'area_kinerja' },
                { data: 'namaKpi', name: 'nama' },
                { data: 'progressKpi', name: 'progressKpi', orderable: false, searchable: false },
                { data: 'penggunaanBiaya', name: 'penggunaanBiaya', orderable: false, searchable: false }
            ]
        });

        $('#filter_kpi_instansi, #filter_kpi_tahun').on('change', function () {
            syncExportLinks();
            table.ajax.reload();
        });

        syncExportLinks();
    });
</script>
@endpush
