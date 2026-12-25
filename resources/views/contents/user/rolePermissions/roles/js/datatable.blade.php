<script>
document.addEventListener('DOMContentLoaded', () => {
    window.roleTable = $('#table_role').DataTable({
        ajax: {
            url: '{{ route('role.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaRole', name: 'name' },
            { data: 'ubahDataUserLain', name: 'ubah_data_user_lain' },
            { data: 'lihatDataUserLain', name: 'lihat_data_user_lain' },
            { data: 'listPermission', name: 'permissions_count', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
