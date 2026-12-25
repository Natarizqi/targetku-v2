<script>
document.addEventListener('DOMContentLoaded', () => {
    window.permissionTable = $('#table_permission').DataTable({
        ajax: {
            url: '{{ route('permission.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.grupPermissionId = document.getElementById('filter_grup_permission')?.value || '';
            },
        },
        columns: [
            { data: 'namaPermission', name: 'name' },
            { data: 'grupPermission', name: 'grup_permission_id', orderable: false, searchable: false },
            { data: 'listRoutePermission', name: 'route_permissions_count', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const filterGrup = document.getElementById('filter_grup_permission');
    if (filterGrup) {
        filterGrup.addEventListener('change', () => {
            window.permissionTable?.ajax.reload();
        });
    }
});
</script>
