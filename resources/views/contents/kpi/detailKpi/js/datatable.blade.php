<script>
const KPI_ID = {{ $kpi->id }};

document.addEventListener('DOMContentLoaded', () => {
    window.kpiProkerTable = $('#table_kpi_proker').DataTable({
        ajax: {
            url: '{{ route('data-kpi.list-program-kerja.datatable', $kpi->id) }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaProgramKerja', name: 'nama_program_kerja' },
            { data: 'periode', name: 'mulai_program_kerja', searchable: false },
            { data: 'progress', name: 'progress', orderable: false, searchable: false },
            { data: 'biaya', name: 'biaya', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
