<script>
document.addEventListener('DOMContentLoaded', () => {
    const excelBase = '{{ route('program-kerja.laporan-by-kpi.export-excel') }}';
    const pdfBase = '{{ route('program-kerja.laporan-by-kpi.export-pdf') }}';

    const syncExportLinks = () => {
        const params = new URLSearchParams();
        const ins = document.getElementById('filter_kpi_instansi')?.value || '';
        const thn = document.getElementById('filter_kpi_tahun')?.value || '';
        if (ins) params.set('instansiId', ins);
        if (thn) params.set('tahun', thn);
        const qs = params.toString() ? `?${params.toString()}` : '';
        document.getElementById('btn_export_kpi_excel')?.setAttribute('href', excelBase + qs);
        document.getElementById('btn_export_kpi_pdf')?.setAttribute('href', pdfBase + qs);
    };

    window.laporanKpiTable = $('#laporan-kpi-table').DataTable({
        ajax: {
            url: '{{ route('program-kerja.laporan-kpi.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_kpi_instansi')?.value || '';
                d.tahun = document.getElementById('filter_kpi_tahun')?.value || '';
            },
        },
        columns: [
            { data: 'areaKinerja', name: 'area_kinerja' },
            { data: 'namaKpi', name: 'nama' },
            { data: 'progressKpi', name: 'progressKpi', orderable: false, searchable: false },
            { data: 'penggunaanBiaya', name: 'penggunaanBiaya', orderable: false, searchable: false },
        ],
    });

    ['filter_kpi_instansi', 'filter_kpi_tahun'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => {
            syncExportLinks();
            window.laporanKpiTable?.ajax.reload();
        });
    });

    syncExportLinks();
});
</script>
