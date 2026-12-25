<script>
const AKU_ID = {{ $areaKinerjaUtama->id }};

document.addEventListener('DOMContentLoaded', () => {
    window.namaKpiTable = $('#table_nama_kpi').DataTable({
        ajax: {
            url: '{{ route('area-kinerja-utama.nama-kpi.datatable', $areaKinerjaUtama->id) }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaKpi', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
