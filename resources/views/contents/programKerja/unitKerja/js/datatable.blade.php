<script>
document.addEventListener('DOMContentLoaded', () => {
    window.unitKerjaProkerTable = $('#table_unit_kerja_proker').DataTable({
        ajax: { url: '{{ route('program-kerja.unit-kerja.datatable', $programKerja->id) }}', type: 'POST' },
        columns: [
            { data: 'namaUnitKerja', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
