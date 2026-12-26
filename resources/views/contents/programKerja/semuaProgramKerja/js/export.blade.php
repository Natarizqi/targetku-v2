<script>
window.exportProker = (type) => {
    const params = new URLSearchParams({
        instansiId: document.getElementById('filter_proker_instansi')?.value || '',
        tahun: document.getElementById('filter_proker_tahun')?.value || '',
        statusPengerjaan: document.getElementById('filter_proker_status')?.value || '',
    });
    const base = type === 'pdf' ? '{{ route('program-kerja.semua.export-pdf') }}' : '{{ route('program-kerja.semua.export-excel') }}';
    window.open(`${base}?${params.toString()}`, '_blank');
};
</script>
