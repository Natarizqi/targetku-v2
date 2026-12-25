<script>
window.syncRangkumanKpi = () => {
    const instansi = document.getElementById('filter_kpi_instansi')?.value || 'null';
    const tahun = document.getElementById('filter_kpi_tahun')?.value || '{{ date('Y') }}';
    if (window.Livewire) {
        window.Livewire.dispatch('updateData', { data: { instansi, tahun } });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    window.dataKpiTable = $('#table_data_kpi').DataTable({
        ajax: {
            url: '{{ route('data-kpi.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_kpi_instansi')?.value || '';
                d.areaKinerja = document.getElementById('filter_kpi_area')?.value || '';
                d.tahun = document.getElementById('filter_kpi_tahun')?.value || '';
            },
        },
        columns: [
            { data: 'namaKpi', name: 'nama' },
            { data: 'targetKpi', name: 'target', orderable: false, searchable: false },
            { data: 'bobotKpi', name: 'bobot', searchable: false },
            { data: 'skorKpi', name: 'skor' },
            { data: 'skorAkhirKpi', name: 'skor_akhir' },
            { data: 'tahunKpi', name: 'tahun' },
            { data: 'namaInstansi', name: 'namaInstansi', orderable: false, searchable: false },
            { data: 'detailKpi', name: 'detailKpi', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    const onFilterChange = () => {
        window.dataKpiTable?.ajax.reload();
        window.syncRangkumanKpi();
    };
    document.getElementById('filter_kpi_instansi')?.addEventListener('change', onFilterChange);
    document.getElementById('filter_kpi_area')?.addEventListener('change', onFilterChange);
    document.getElementById('filter_kpi_tahun')?.addEventListener('change', onFilterChange);
});
</script>
