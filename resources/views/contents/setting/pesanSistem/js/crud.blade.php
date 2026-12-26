<script>
    function openPesanModal() {
        const form = document.getElementById('form_pesan_sistem');
        form.reset();
        document.getElementById('pesan_id').value = '';
        App.setSelectValue('pesan_namaParameter', '');
        document.querySelector('#modal_pesan_sistem [data-modal-title]').textContent = 'Tambah Pesan Sistem';
        App.clearFormErrors(form);
        App.openModal('modal_pesan_sistem');
    }

    function editPesanSistem(id) {
        const form = document.getElementById('form_pesan_sistem');
        App.clearFormErrors(form);
        fetch("{{ url('setting/pesan-sistem') }}/" + id + "/edit", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.getElementById('pesan_id').value = id;
                App.setSelectValue('pesan_namaParameter', res.response.namaParameter || '');
                document.getElementById('pesan_isi').value = res.response.isi || '';
                document.querySelector('#modal_pesan_sistem [data-modal-title]').textContent = 'Edit Pesan Sistem';
                App.openModal('modal_pesan_sistem');
            } else {
                App.toast('error', res.message || 'Data tidak ditemukan.');
            }
        });
    }

    function hapusPesanSistem(id) {
        App.confirmDelete("{{ url('setting/pesan-sistem') }}/" + id + "/destroy", {
            title: 'Hapus Pesan Sistem?',
            message: 'Pesan ini akan dihapus dari konfigurasi sistem.',
            onSuccess: () => window.pesanTable?.ajax.reload(null, false)
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('form_pesan_sistem').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('pesan_id').value;
            const url = id
                ? "{{ url('setting/pesan-sistem') }}/" + id + "/update"
                : "{{ route('setting.pesan-sistem.store') }}";
            App.submitAjaxForm(this, {
                url: url,
                method: id ? 'PUT' : 'POST',
                modalId: 'modal_pesan_sistem',
                onSuccess: () => window.pesanTable?.ajax.reload(null, false)
            });
        });
    });
</script>
