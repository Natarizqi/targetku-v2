<script>
    function randomFolderKey() {
        return 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function openPromosiModal() {
        const form = document.getElementById('form_promosi');
        form.reset();
        document.getElementById('promosi_id').value = '';
        document.getElementById('promosi_folderFile').value = randomFolderKey();
        document.getElementById('promosi_thumb_status').textContent = 'Opsional — format JPG/PNG/WEBP.';
        document.querySelector('#modal_promosi [data-modal-title]').textContent = 'Tambah Promosi Produk';
        App.clearFormErrors(form);
        if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { promosiProdukId: null });
        App.openModal('modal_promosi');
    }

    function uploadPromosiThumb(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('file-upload', input.files[0]);
        fd.append('folderFile', document.getElementById('promosi_folderFile').value);
        document.getElementById('promosi_thumb_status').textContent = 'Mengunggah thumbnail...';

        fetch("{{ route('promosi-produk.file-upload.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200) {
                document.getElementById('promosi_thumb_status').textContent = 'Thumbnail siap disimpan: ' + (res.response?.filename || 'OK');
                App.toast('success', res.message || 'Thumbnail diunggah.');
            } else {
                document.getElementById('promosi_thumb_status').textContent = res.message || 'Gagal mengunggah thumbnail.';
                App.toast('error', res.message || 'Gagal mengunggah thumbnail.');
            }
        });
    }

    function editPromosi(id) {
        const form = document.getElementById('form_promosi');
        App.clearFormErrors(form);
        document.getElementById('promosi_folderFile').value = randomFolderKey();
        document.getElementById('promosi_thumb_status').textContent = 'Unggah gambar baru jika ingin mengganti thumbnail.';
        fetch("{{ url('setting/promosi-produk') }}/" + id + "/edit", { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(res => {
                if (res.code === 200 && res.response) {
                    document.getElementById('promosi_id').value = id;
                    document.getElementById('promosi_judul').value = res.response.judul || '';
                    document.getElementById('promosi_deskripsi').value = res.response.deskripsi || '';
                    document.querySelector('#modal_promosi [data-modal-title]').textContent = 'Edit Promosi Produk';
                    if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { promosiProdukId: id });
                    App.openModal('modal_promosi');
                }
            });
    }

    function detailPromosi(id) {
        if (window.Livewire) Livewire.dispatch('detailPromosiProduk', { id: id });
        App.openModal('modal_detail_promosi');
    }

    function hapusPromosi(id) {
        App.confirmDelete("{{ url('setting/promosi-produk') }}/" + id + "/destroy", {
            title: 'Hapus Promosi Produk?',
            message: 'Data promosi beserta thumbnail akan dihapus permanen.',
            onSuccess: () => window.promosiTable?.ajax.reload(null, false)
        });
    }

    function hapusThumbMainPromosi(id) {
        App.confirmDelete("{{ url('setting/promosi-produk') }}/" + id + "/file-upload", {
            title: 'Hapus Thumbnail?',
            message: 'Thumbnail promosi akan dihapus dari server.',
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { promosiProdukId: id });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('form_promosi').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('promosi_id').value;
            const url = id
                ? "{{ url('setting/promosi-produk') }}/" + id + "/update"
                : "{{ route('promosi-produk.store') }}";
            App.submitAjaxForm(this, {
                url: url,
                method: id ? 'PUT' : 'POST',
                modalId: 'modal_promosi',
                onSuccess: () => window.promosiTable?.ajax.reload(null, false)
            });
        });
    });
</script>
