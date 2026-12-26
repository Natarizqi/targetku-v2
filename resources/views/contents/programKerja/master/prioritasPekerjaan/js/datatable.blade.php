<script>
document.addEventListener('DOMContentLoaded', () => {
    window.prioritasTable = $('#table_prioritas').DataTable({
        ajax: {
            url: '{{ route('prioritas-pekerjaan.datatable') }}',
            type: 'POST',
            data: (d) => { d.instansiId = document.getElementById('filter_instansi_prioritas')?.value || ''; },
        },
        columns: [
            { data: 'namaPrioritasPekerjaan', name: 'nama' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
    document.getElementById('filter_instansi_prioritas')?.addEventListener('change', () => window.prioritasTable?.ajax.reload());
});
</script>
