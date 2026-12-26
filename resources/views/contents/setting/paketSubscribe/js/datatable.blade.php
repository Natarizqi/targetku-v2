<script>
document.addEventListener('DOMContentLoaded', () => {
    window.paketSubscribeTable = $('#paket-subscribe-table').DataTable({
        ajax: {
            url: '{{ route('setting.paket-subscribe.datatable') }}',
            type: 'POST',
        },
        columns: [
            { data: 'namaPaket', name: 'nama_paket' },
            { data: 'lamaMasa', name: 'lama_masa_subscribe', searchable: false },
            { data: 'jumlahInstansi', name: 'instansi_count', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
    });
});
</script>
