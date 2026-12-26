<script>
    function formatTermTag(tag) {
        const el = document.getElementById('term_isi');
        const start = el.selectionStart || 0;
        const end = el.selectionEnd || 0;
        const selected = el.value.substring(start, end) || 'Teks';
        const wrapped = `<${tag}>${selected}</${tag}>`;
        el.value = el.value.substring(0, start) + wrapped + el.value.substring(end);
        el.focus();
    }

    function openTermModal() {
        const form = document.getElementById('form_term');
        form.reset();
        document.getElementById('term_id').value = '';
        App.setSelectValue('term_nama', '');
        document.querySelector('#modal_term [data-modal-title]').textContent = 'Tambah Dokumen Term';
        App.clearFormErrors(form);
        App.openModal('modal_term');
    }

    function showTerm(id) {
        fetch("{{ url('setting/term') }}/" + id + "/show", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.querySelector('#modal_term_preview [data-modal-title]').textContent = res.response.nama_term || 'Pratinjau';
                document.getElementById('term_preview_body').innerHTML = res.response.isi || '<p class="text-muted-foreground">Konten kosong.</p>';
                App.openModal('modal_term_preview');
            }
        });
    }

    function editTerm(id) {
        const form = document.getElementById('form_term');
        App.clearFormErrors(form);
        fetch("{{ url('setting/term') }}/" + id + "/edit", {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.code === 200 && res.response) {
                document.getElementById('term_id').value = id;
                App.setSelectValue('term_nama', res.response.nama_term || '');
                document.getElementById('term_isi').value = res.response.isi || '';
                document.querySelector('#modal_term [data-modal-title]').textContent = 'Edit Dokumen Term';
                App.openModal('modal_term');
            } else {
                App.toast('error', res.message || 'Data tidak ditemukan.');
            }
        });
    }

    function hapusTerm(id) {
        App.confirmDelete("{{ url('setting/term') }}/" + id + "/destroy", {
            title: 'Hapus Dokumen Term?',
            message: 'Dokumen kebijakan ini akan dihapus permanen.',
            onSuccess: () => window.termTable?.ajax.reload(null, false)
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('form_term').addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('term_id').value;
            const url = id
                ? "{{ url('setting/term') }}/" + id + "/update"
                : "{{ route('setting.term.store') }}";
            App.submitAjaxForm(this, {
                url: url,
                method: id ? 'PUT' : 'POST',
                modalId: 'modal_term',
                onSuccess: () => window.termTable?.ajax.reload(null, false)
            });
        });
    });
</script>
