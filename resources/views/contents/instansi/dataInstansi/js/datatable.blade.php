<script>
document.addEventListener('DOMContentLoaded', () => {
    window.instansiTable = $('#table_instansi').DataTable({
        ajax: {
            url: '{{ route('data-instansi.datatable') }}',
            type: 'POST',
            data: (d) => {
                d.status = document.getElementById('filter_status_instansi')?.value || '';
                d.status_reg = document.getElementById('filter_status_reg_instansi')?.value || '';
            },
        },
        columns: [
            { data: 'namaInstansi', name: 'nama_instansi' },
            { data: 'telpEmail', name: 'email', orderable: false },
            { data: 'ketStatus', name: 'status', searchable: false },
            { data: 'subscribe', name: 'expired_date', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });

    ['filter_status_instansi', 'filter_status_reg_instansi'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => {
            window.instansiTable?.ajax.reload();
        });
    });
});

window.filterMenungguVerifikasi = () => {
    App.setSelectValue?.('#filter_status_instansi', '');
    App.setSelectValue?.('#filter_status_reg_instansi', 'Menunggu');
    window.instansiTable?.ajax.reload();
};
</script>
