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

    window.riwayatSubscribeTable = $('#riwayat-subscribe-table').DataTable({
        order: [[0, 'desc']],
        ajax: {
            url: '{{ route('setting.paket-subscribe.riwayat-datatable') }}',
            type: 'POST',
            data: (d) => {
                d.instansiId = document.getElementById('filter_riwayat_instansi')?.value || '';
                d.mode = document.getElementById('filter_riwayat_mode')?.value || '';
            },
        },
        columns: [
            { data: 'waktu', name: 'created_at', searchable: false },
            { data: 'instansiNama', name: 'instansiNama', orderable: false },
            { data: 'paketInfo', name: 'nama_paket', orderable: false },
            { data: 'masaAktif', name: 'expired_sesudah', searchable: false },
            { data: 'modeBadge', name: 'mode', searchable: false },
            { data: 'adminCatatan', name: 'catatan', orderable: false },
        ],
    });

    ['filter_riwayat_instansi', 'filter_riwayat_mode'].forEach((id) => {
        document.getElementById(id)?.addEventListener('change', () => {
            window.riwayatSubscribeTable?.ajax.reload();
        });
    });
});
</script>
