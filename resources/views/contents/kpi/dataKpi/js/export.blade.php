<script>
window.exportKpi = (type) => {
    const params = new URLSearchParams({
        instansiId: document.getElementById('filter_kpi_instansi')?.value || '',
        tahun: document.getElementById('filter_kpi_tahun')?.value || '',
    });
    const base = type === 'pdf' ? '{{ route('data-kpi.export-pdf') }}' : '{{ route('data-kpi.export-excel') }}';
    window.open(`${base}?${params.toString()}`, '_blank');
};
</script>
