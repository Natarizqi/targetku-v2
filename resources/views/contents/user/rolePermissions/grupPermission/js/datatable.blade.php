<script>
document.addEventListener('DOMContentLoaded', () => {
    window.grupPermissionTable = $('#table_grup_permission').DataTable({
        ajax: {
            url: '{{ route('grup-permission.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaGrupPermission', name: 'name' },
            { data: 'jumlahPermission', name: 'permissions_count', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
