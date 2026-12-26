<script>
const PROKER_ID = {{ $programKerja->id }};

document.addEventListener('DOMContentLoaded', () => {
    window.pekerjaanTable = $('#table_pekerjaan').DataTable({
        ajax: {
            url: '{{ route('program-kerja.pekerjaan.datatable', $programKerja->id) }}',
            type: 'POST',
            data: (d) => {
                d.statusPekerjaan = document.getElementById('filter_pekerjaan_status')?.value || '';
                d.prioritasId = document.getElementById('filter_pekerjaan_prioritas')?.value || '';
            },
        },
        columns: [
            { data: 'namaPekerjaan', name: 'judul' },
            { data: 'batasWaktu', name: 'batas_waktu' },
            { data: 'leaderPekerjaan', name: 'leaderPekerjaan', orderable: false, searchable: false },
            { data: 'biaya', name: 'biaya', searchable: false },
            { data: 'prioritasPekerjaan', name: 'prioritas_id', orderable: false, searchable: false },
            { data: 'statusPekerjaan', name: 'status_pekerjaan', orderable: false, searchable: false },
            { data: 'validasi', name: 'status_validasi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_pekerjaan_status', 'filter_pekerjaan_prioritas'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => window.pekerjaanTable?.ajax.reload());
    });
});
</script>
