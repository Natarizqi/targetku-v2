<script>
document.addEventListener('DOMContentLoaded', () => {
    window.jenisPekerjaanTable = $('#table_jenis_pekerjaan').DataTable({
        ajax: { url: '{{ route('jenis-pekerjaan.datatable') }}', type: 'POST' },
        columns: [
            { data: 'namaJenisPekerjaan', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
