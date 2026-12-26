<script>
document.addEventListener('DOMContentLoaded', () => {
    window.jabatanTable = $('#table_jabatan').DataTable({
        ajax: {
            url: '{{ route('data-pegawai.jabatan.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_jabatan')?.value || '';
                d.status = document.getElementById('filter_status_jabatan')?.value || '';
            },
        },
        columns: [
            { data: 'namaJabatan', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'jumlahSdm', name: 'manajemen_count', searchable: false },
            { data: 'statusData', name: 'status', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_instansi_jabatan', 'filter_status_jabatan'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => window.jabatanTable?.ajax.reload());
    });
});
</script>
