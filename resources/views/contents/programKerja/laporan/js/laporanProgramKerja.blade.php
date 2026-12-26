<script>
document.addEventListener('DOMContentLoaded', () => {
    window.laporanProkerTable = $('#laporan-program-kerja-table').DataTable({
        ajax: {
            url: '{{ route('program-kerja.laporan-program-kerja.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.filterBatasWaktu = document.getElementById('filter_tanggal_gabungan')?.value || '';
            },
        },
        columns: [
            { data: 'namaProgramKerja', name: 'nama_program_kerja' },
            { data: 'batasWaktu', name: 'batas_waktu' },
            { data: 'dataKpi', name: 'dataKpi', orderable: false, searchable: false },
            { data: 'biaya', name: 'biaya', orderable: false, searchable: false },
            { data: 'pekerjaanProker', name: 'pekerjaanProker', orderable: false, searchable: false },
        ],
    });
});
</script>
