<script>
document.addEventListener('DOMContentLoaded', () => {
    window.karyawanTable = $('#table_karyawan').DataTable({
        ajax: {
            url: '{{ route('data-karyawan.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_instansi_karyawan')?.value || '';
                d.unitKerjaId = document.getElementById('filter_unit_karyawan')?.value || '';
                d.status = document.getElementById('filter_status_karyawan')?.value || '';
            },
        },
        columns: [
            { data: 'identitas', name: 'identitas' },
            { data: 'jabatanUnit', name: 'jabatanUnit', orderable: false, searchable: false },
            { data: 'bebanKerja', name: 'totalPekerjaan', searchable: false },
            { data: 'statusData', name: 'status', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_instansi_karyawan', 'filter_unit_karyawan', 'filter_status_karyawan'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => {
            window.karyawanTable?.ajax.reload();
        });
    });
});
</script>
