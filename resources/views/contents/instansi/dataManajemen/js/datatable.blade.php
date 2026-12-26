<script>
document.addEventListener('DOMContentLoaded', () => {
    window.manajemenTable = $('#table_manajemen').DataTable({
        ajax: {
            url: '{{ route('data-manajemen.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansi_manajemen_id = document.getElementById('filter_instansi_manajemen')?.value || 'semua';
                d.unit_kerja_id = document.getElementById('filter_unit_kerja_manajemen')?.value || '';
                d.status = document.getElementById('filter_status_manajemen')?.value || '';
            },
        },
        columns: [
            { data: 'identitas', name: 'identitas' },
            { data: 'jabatanUnit', name: 'jabatanUnit', orderable: false, searchable: false },
            { data: 'kontak', name: 'kontak', orderable: false, searchable: false },
            { data: 'subscribe', name: 'expired_date', searchable: false },
            { data: 'status', name: 'status', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_instansi_manajemen', 'filter_unit_kerja_manajemen', 'filter_status_manajemen'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => {
            window.manajemenTable?.ajax.reload();
        });
    });
});
</script>
