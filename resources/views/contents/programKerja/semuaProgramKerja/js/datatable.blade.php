<script>
document.addEventListener('DOMContentLoaded', () => {
    window.semuaProkerTable = $('#table_semua_proker').DataTable({
        ajax: {
            url: '{{ route('program-kerja.semua.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_proker_instansi')?.value || '';
                d.tahun = document.getElementById('filter_proker_tahun')?.value || '';
                d.statusPengerjaan = document.getElementById('filter_proker_status')?.value || '';
            },
        },
        columns: [
            { data: 'namaProgramKerja', name: 'nama_program_kerja' },
            { data: 'batasWaktu', name: 'mulai_program_kerja', orderable: false, searchable: false },
            { data: 'biaya', name: 'biaya', orderable: false, searchable: false },
            { data: 'leaderProker', name: 'leaderProker', orderable: false, searchable: false },
            { data: 'progressProgramKerja', name: 'progressProgramKerja', orderable: false, searchable: false },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'statusPengerjaan', name: 'status_pengerjaan', orderable: false, searchable: false },
            { data: 'lihatProgramKerja', name: 'lihatProgramKerja', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_proker_instansi', 'filter_proker_tahun', 'filter_proker_status'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => window.semuaProkerTable?.ajax.reload());
    });
});
</script>
