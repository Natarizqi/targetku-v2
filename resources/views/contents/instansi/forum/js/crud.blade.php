<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('form_forum');
        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('forum_id').value;
            await App.submitAjaxForm(form, {
                url: id ? `{{ url('forum') }}/${id}/update` : '{{ route('forum.store') }}',
                method: id ? 'PUT' : 'POST',
                tableSelector: '#table_forum',
                modalId: 'modal_forum',
            });
        });
    });

    window.openForumModal = () => {
        const form = document.getElementById('form_forum');
        form.reset();
        App.clearFormErrors(form);
        document.getElementById('forum_id').value = '';
        document.querySelector('#modal_forum [data-modal-title]').textContent = 'Buat Bahasan Forum';
        App.openModal('modal_forum');
    };

    window.editForum = async (id) => {
        const form = document.getElementById('form_forum');
        App.clearFormErrors(form);
        const res = await fetch(`{{ url('forum') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
        const data = await res.json();
        if (!res.ok || !data.response) {
            App.toast('error', data.message || 'Gagal memuat bahasan');
            return;
        }

        document.getElementById('forum_id').value = data.response.id;
        document.getElementById('forum_judul').value = data.response.judul || '';
        document.getElementById('forum_isi').value = data.response.isi || '';
        document.querySelector('#modal_forum [data-modal-title]').textContent = 'Ubah Bahasan Forum';
        App.openModal('modal_forum');
    };
</script>
