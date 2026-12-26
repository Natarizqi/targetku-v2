<script>
document.addEventListener('DOMContentLoaded', () => {
    window.unitKerjaTable = $('#table_unit_kerja').DataTable({
        ajax: {
            url: '{{ route('data-pegawai.unit-kerja.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_unit')?.value || '';
                d.status = document.getElementById('filter_status_unit')?.value || '';
            },
        },
        columns: [
            { data: 'namaUnitKerja', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'jumlahSdm', name: 'manajemen_count', searchable: false },
            { data: 'statusData', name: 'status', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_instansi_unit', 'filter_status_unit'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => window.unitKerjaTable?.ajax.reload());
    });
});
</script>
