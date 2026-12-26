<script>
    const FORUM_ID = {{ $forum->id ?? 0 }};

    document.addEventListener('DOMContentLoaded', () => {
        const formSend = document.getElementById('form_send_komentar');
        formSend?.addEventListener('submit', async (e) => {
            e.preventDefault();
            await App.submitAjaxForm(formSend, {
                url: '{{ route('forum-interaksi.send-komentar') }}',
                method: 'POST',
                onSuccess: () => {
                    formSend.reset();
                    cancelReply();
                    if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
                },
            });
        });

        const formEdit = document.getElementById('form_edit_komentar');
        formEdit?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('edit_komentar_id').value;
            await App.submitAjaxForm(formEdit, {
                url: `{{ url('forum-interaksi') }}/${id}/update`,
                method: 'PUT',
                modalId: 'modal_edit_komentar',
                onSuccess: () => {
                    if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
                },
            });
        });
    });

    window.replyKomentar = (parentId, authorName) => {
        document.getElementById('komentar_parentId').value = parentId;
        document.getElementById('reply_target_name').textContent = authorName;
        const box = document.getElementById('reply_indicator');
        box.classList.remove('hidden');
        box.classList.add('flex');
        document.getElementById('komentar_input')?.focus();
    };

    window.cancelReply = () => {
        document.getElementById('komentar_parentId').value = '';
        const box = document.getElementById('reply_indicator');
        box?.classList.add('hidden');
        box?.classList.remove('flex');
    };

    window.editKomentar = async (id) => {
        const form = document.getElementById('form_edit_komentar');
        App.clearFormErrors(form);
        const res = await fetch(`{{ url('forum-interaksi') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
        const data = await res.json();
        if (!res.ok || !data.response) {
            App.toast('error', data.message || 'Gagal memuat komentar');
            return;
        }
        document.getElementById('edit_komentar_id').value = id;
        document.getElementById('edit_komentar_isi').value = data.response.komentar || '';
        App.openModal('modal_edit_komentar');
    };

    window.hapusKomentar = (id) => {
        App.confirmDelete(`{{ url('forum-interaksi') }}/${id}/destroy`, {
            title: 'Hapus komentar ini?',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
            },
        });
    };
</script>
