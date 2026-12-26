<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.forumTable = $('#table_forum').DataTable({
            ajax: {
                url: '{{ route('forum.datatable') }}',
                type: 'POST',
            },
            columns: [
                { data: 'judulBahasan', name: 'judul' },
                { data: 'penulis', name: 'penulis', orderable: false, searchable: false },
                { data: 'bukaForum', name: 'bukaForum', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' },
            ],
        });
    });
</script>
