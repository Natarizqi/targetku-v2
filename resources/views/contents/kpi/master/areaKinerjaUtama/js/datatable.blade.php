<script>
document.addEventListener('DOMContentLoaded', () => {
    window.akuTable = $('#table_aku').DataTable({
        ajax: {
            url: '{{ route('area-kinerja-utama.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_aku_instansi')?.value || '';
                d.tahun = document.getElementById('filter_aku_tahun')?.value || '';
            },
        },
        columns: [
            { data: 'namaAreaKinerjaUtama', name: 'nama' },
            { data: 'instansiId', name: 'instansi_id', orderable: false, searchable: false },
            { data: 'tahun', name: 'tahun' },
            { data: 'jenisData', name: 'jenis_data' },
            { data: 'namaKpi', name: 'list_nama_kpi_count', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_aku_instansi')?.addEventListener('change', () => window.akuTable?.ajax.reload());
    document.getElementById('filter_aku_tahun')?.addEventListener('change', () => window.akuTable?.ajax.reload());
});
</script>
