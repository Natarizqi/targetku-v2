<script>
document.addEventListener('DOMContentLoaded', () => {
    window.eDokumenTable = $('#table_edokumen').DataTable({
        ajax: {
            url: '{{ route('e-dokumen.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_edokumen')?.value || '';
            },
        },
        columns: [
            { data: 'dokumen', name: 'dokumen' },
            { data: 'ukuran', name: 'ukuran_dokumen', searchable: false },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    document.getElementById('filter_instansi_edokumen')?.addEventListener('change', () => {
        window.eDokumenTable?.ajax.reload();
    });
});
</script>
