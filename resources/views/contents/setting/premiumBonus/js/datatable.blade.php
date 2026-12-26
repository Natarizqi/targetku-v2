<script>
    $(function () {
        window.bonusTable = $('#premium-bonus-table').DataTable({
            processing: true,
            serverSide: true,
            language: App.dataTableLanguage,
            ajax: {
                url: "{{ route('premium-bonus.datatable') }}",
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken() },
                data: function (d) {
                    d.unggulan = $('#filter_bonus_unggulan').val() || '';
                }
            },
            columns: [
                { data: 'judulBonus', name: 'judul' },
                { data: 'deskripsiBonus', name: 'deskripsi' },
                { data: 'bonusUnggulan', name: 'unggulan' },
                { data: 'detailPremiumBonus', name: 'detailPremiumBonus', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        $('#filter_bonus_unggulan').on('change', function () {
            window.bonusTable.ajax.reload();
        });
    });
</script>
