<script>
document.addEventListener('DOMContentLoaded', () => {
    window.menuTable = $('#table_menu').DataTable({
        paging: false,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: '{{ route('menu.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'nama_menu', name: 'nama_menu' },
            { data: 'section_menu', name: 'section_menu', orderable: false, searchable: false },
            { data: 'urls', name: 'url', orderable: false },
            { data: 'parent_menu', name: 'parent_menu', orderable: false, searchable: false },
            { data: 'icon', name: 'icon', orderable: false, searchable: false },
            { data: 'hak_akses', name: 'hak_akses', orderable: false, searchable: false },
            { data: 'urutan_menu', name: 'urutan', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
