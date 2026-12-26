<script>
    $(function () {
        window.pesanTable = $('#pesan-sistem-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('setting.pesan-sistem.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'nama_parameter', name: 'nama_parameter' },
                { data: 'isi', name: 'isi' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });
    });
</script>
