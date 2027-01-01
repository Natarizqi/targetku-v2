<script>
    function randomPanduanKey() {
        return 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function openPanduanModal() {
        const form = document.getElementById('form_panduan');
        form.reset();
        document.getElementById('panduan_id').value = '';
        document.getElementById('panduan_folderFile').value = randomPanduanKey();
        document.getElementById('panduan_folderLampiran').value = randomPanduanKey();
        document.getElementById('panduan_thumb_status').textContent = 'Format JPG/PNG/WEBP.';
        document.getElementById('panduan_lampiran_status').textContent = 'PDF/DOCX/XLSX/ZIP.';
        document.querySelector('#modal_panduan [data-modal-title]').textContent = 'Tambah Panduan Sistem';
        App.clearFormErrors(form);
        if (window.Livewire) {
            Livewire.dispatch('dataPanduanSistem', { panduanSistemId: null, dataPanduanSistemId: null });
        }
        App.openModal('modal_panduan');
    }

    function uploadPanduanThumb(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('file-upload', input.files[0]);
        fd.append('folderFile', document.getElementById('panduan_folderFile').value);
        document.getElementById('panduan_thumb_status').textContent = 'Mengunggah...';
        fetch("{{ route('panduan-sistem.file-upload.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('panduan_thumb_status').textContent = res.code === 200 ? 'Thumbnail siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.code === 200 ? 'success' : 'error', res.message || 'Selesai.');
        });
    }

    function uploadPanduanLampiran(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('lampiran-file', input.files[0]);
        fd.append('folderLampiran', document.getElementById('panduan_folderLampiran').value);
        document.getElementById('panduan_lampiran_status').textContent = 'Mengunggah...';
        fetch("{{ route('panduan-sistem.lampiran-file.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('panduan_lampiran_status').textContent = res.code === 200 ? 'Lampiran siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.code === 200 ? 'success' : 'error', res.message || 'Selesai.');
        });
    }

    function editPanduan(id) {
        const form = document.getElementById('form_panduan');
        App.clearFormErrors(form);
        document.getElementById('panduan_folderFile').value = randomPanduanKey();
        document.getElementById('panduan_folderLampiran').value = randomPanduanKey();
        fetch("{{ url('setting/panduan-sistem') }}/" + id + "/edit", { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(res => {
                if (res.code === 200 && res.response) {
                    document.getElementById('panduan_id').value = id;
                    document.getElementById('panduan_judul').value = res.response.judul || '';
                    document.getElementById('panduan_deskripsi').value = res.response.deskripsi || '';
                    document.querySelector('#modal_panduan [data-modal-title]').textContent = 'Edit Panduan Sistem';
                    if (window.Livewire) {
                        Livewire.dispatch('dataPanduanSistem', { panduanSistemId: id, dataPanduanSistemId: id });
                    }
                    App.openModal('modal_panduan');
                }
            });
    }

    function detailPanduan(id) {
        if (window.Livewire) Livewire.dispatch('detailPanduanSistem', { id: id });
        App.openModal('modal_detail_panduan');
    }

    function hapusPanduan(id) {
        App.confirmDelete("{{ url('setting/panduan-sistem') }}/" + id + "/destroy", {
            title: 'Hapus Panduan Sistem?',
            message: 'Panduan beserta thumbnail dan lampiran akan dihapus permanen.',
            onSuccess: () => window.panduanTable?.ajax.reload(null, false)
        });
    }

    function hapusThumbMainPanduan(id) {
        App.confirmDelete("{{ url('setting/panduan-sistem') }}/" + id + "/file-upload", {
            title: 'Hapus Thumbnail?',
            message: 'Thumbnail panduan akan dihapus.',
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { panduanSistemId: id, dataPanduanSistemId: id });
            }
        });
    }

    function hapusLampiranMainPanduan(fileId, panduanId) {
        App.confirmDelete("{{ url('setting/panduan-sistem') }}/" + fileId + "/lampiran-file", {
            title: 'Hapus Lampiran?',
            message: 'File lampiran ini akan dihapus dari panduan.',
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { panduanSistemId: panduanId, dataPanduanSistemId: panduanId });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('form_panduan').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('panduan_id').value;
            const url = id
                ? "{{ url('setting/panduan-sistem') }}/" + id + "/update"
                : "{{ route('panduan-sistem.store') }}";
            App.submitAjaxForm(this, {
                url: url,
                method: id ? 'PUT' : 'POST',
                modalId: 'modal_panduan',
                onSuccess: () => window.panduanTable?.ajax.reload(null, false)
            });
        });
    });
</script>
