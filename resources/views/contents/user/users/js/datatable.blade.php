<script>
document.addEventListener('DOMContentLoaded', () => {
    window.userTable = $('#table_users').DataTable({
        ajax: {
            url: '{{ route('user.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.roleId = document.getElementById('filter_user_role')?.value || '';
                d.status = document.getElementById('filter_user_status')?.value || '';
            },
        },
        columns: [
            { data: 'username', name: 'username' },
            { data: 'nama', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'status', name: 'is_aktif', orderable: false, searchable: false },
            { data: 'role', name: 'role', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_user_role', 'filter_user_status'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', () => window.userTable?.ajax.reload());
        }
    });
});
</script>
