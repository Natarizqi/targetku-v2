<script>
document.addEventListener('DOMContentLoaded', () => {
    window.routePermissionTable = $('#table_route_permission').DataTable({
        ajax: {
            url: '{{ route('route-permission.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'url', name: 'name' },
            { data: 'keteranganUrl', name: 'keterangan' },
            { data: 'jumlahPermission', name: 'permissions_count', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
