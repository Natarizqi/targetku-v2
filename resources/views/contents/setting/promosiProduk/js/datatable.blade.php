<script>
    $(function () {
        window.promosiTable = $('#promosi-produk-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('promosi-produk.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() }
            },
            columns: [
                { data: 'judulPromosi', name: 'judul' },
                { data: 'deskripsiPromosi', name: 'deskripsi' },
                { data: 'detailPromosiProduk', name: 'detailPromosiProduk', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });
    });
</script>
