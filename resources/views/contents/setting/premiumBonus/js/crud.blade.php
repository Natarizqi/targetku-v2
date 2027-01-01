<script>
    function randomBonusKey() {
        return 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function openBonusModal() {
        const form = document.getElementById('form_bonus');
        form.reset();
        document.getElementById('bonus_id').value = '';
        document.getElementById('bonus_folderFile').value = randomBonusKey();
        document.getElementById('bonus_folderLampiran').value = randomBonusKey();
        App.setSelectValue('#bonus_unggulan', 'tidak');
        document.getElementById('bonus_thumb_status').textContent = 'Format JPG/PNG/WEBP.';
        document.getElementById('bonus_lampiran_status').textContent = 'PDF/DOCX/XLSX/ZIP.';
        document.querySelector('#modal_bonus [data-modal-title]').textContent = 'Tambah Premium Bonus';
        App.clearFormErrors(form);
        if (window.Livewire) {
            Livewire.dispatch('dataPremiumBonus', { premiumBonusId: null, dataPremiumBonusId: null });
        }
        App.openModal('modal_bonus');
    }

    function uploadBonusThumb(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('file-upload', input.files[0]);
        fd.append('folderFile', document.getElementById('bonus_folderFile').value);
        document.getElementById('bonus_thumb_status').textContent = 'Mengunggah...';
        fetch("{{ route('premium-bonus.file-upload.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('bonus_thumb_status').textContent = res.code === 200 ? 'Thumbnail siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.code === 200 ? 'success' : 'error', res.message || 'Selesai.');
        });
    }

    function uploadBonusLampiran(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('lampiran-file', input.files[0]);
        fd.append('folderLampiran', document.getElementById('bonus_folderLampiran').value);
        document.getElementById('bonus_lampiran_status').textContent = 'Mengunggah...';
        fetch("{{ route('premium-bonus.lampiran-file.store') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Accept': 'application/json' },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('bonus_lampiran_status').textContent = res.code === 200 ? 'Lampiran siap disimpan.' : (res.message || 'Gagal.');
            App.toast(res.code === 200 ? 'success' : 'error', res.message || 'Selesai.');
        });
    }

    function editBonus(id) {
        const form = document.getElementById('form_bonus');
        App.clearFormErrors(form);
        document.getElementById('bonus_folderFile').value = randomBonusKey();
        document.getElementById('bonus_folderLampiran').value = randomBonusKey();
        fetch("{{ url('setting/premium-bonus') }}/" + id + "/edit", { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(res => {
                if (res.code === 200 && res.response) {
                    document.getElementById('bonus_id').value = id;
                    document.getElementById('bonus_judul').value = res.response.judulBonus || '';
                    document.getElementById('bonus_deskripsi').value = res.response.deskripsiBonus || '';
                    App.setSelectValue('#bonus_unggulan', res.response.unggulanType || 'tidak');
                    document.querySelector('#modal_bonus [data-modal-title]').textContent = 'Edit Premium Bonus';
                    if (window.Livewire) {
                        Livewire.dispatch('dataPremiumBonus', { premiumBonusId: id, dataPremiumBonusId: id });
                    }
                    App.openModal('modal_bonus');
                }
            });
    }

    function detailBonus(id) {
        if (window.Livewire) Livewire.dispatch('detailPremiumBonus', { id: id });
        App.openModal('modal_detail_bonus');
    }

    function hapusBonus(id) {
        App.confirmDelete("{{ url('setting/premium-bonus') }}/" + id + "/destroy", {
            title: 'Hapus Premium Bonus?',
            message: 'Data bonus beserta thumbnail dan lampiran akan dihapus permanen.',
            onSuccess: () => window.bonusTable?.ajax.reload(null, false)
        });
    }

    function hapusThumbMainBonus(id) {
        App.confirmDelete("{{ url('setting/premium-bonus') }}/" + id + "/file-upload", {
            title: 'Hapus Thumbnail?',
            message: 'Thumbnail bonus akan dihapus.',
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPremiumBonus', { premiumBonusId: id, dataPremiumBonusId: id });
            }
        });
    }

    function hapusLampiranMainBonus(fileId, bonusId) {
        App.confirmDelete("{{ url('setting/premium-bonus') }}/" + fileId + "/lampiran-file", {
            title: 'Hapus Lampiran?',
            message: 'File lampiran ini akan dihapus dari bonus.',
            onSuccess: () => {
                if (window.Livewire) Livewire.dispatch('dataPremiumBonus', { premiumBonusId: bonusId, dataPremiumBonusId: bonusId });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('form_bonus').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('bonus_id').value;
            const url = id
                ? "{{ url('setting/premium-bonus') }}/" + id + "/update"
                : "{{ route('premium-bonus.store') }}";
            App.submitAjaxForm(this, {
                url: url,
                method: id ? 'PUT' : 'POST',
                modalId: 'modal_bonus',
                onSuccess: () => window.bonusTable?.ajax.reload(null, false)
            });
        });
    });
</script>
