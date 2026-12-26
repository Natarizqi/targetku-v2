<script>
const PROKER_ID = {{ $programKerja->id }};

document.addEventListener('DOMContentLoaded', () => {
    window.kpiProkerTabTable = $('#table_kpi_proker_tab').DataTable({
        ajax: {
            url: '{{ route('program-kerja.kpi.datatable', $programKerja->id) }}',
            type: 'POST',
            data: (d) => { d.tahun = '{{ $tahunProker }}'; },
        },
        columns: [
            { data: 'namaKpi', name: 'nama' },
            { data: 'targetKpi', name: 'target', orderable: false, searchable: false },
            { data: 'bobotKpi', name: 'bobot', searchable: false },
            { data: 'skorKpi', name: 'skor' },
            { data: 'skorAkhirKpi', name: 'skor_akhir' },
            { data: 'jumlahPekerjaan', name: 'jumlahPekerjaan', searchable: false },
            { data: 'detailKpi', name: 'detailKpi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
