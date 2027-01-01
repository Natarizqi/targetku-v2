<script>
    const FORUM_ID = {{ $forum->id ?? 0 }};
    let activeReplySlotId = null;

    document.addEventListener('DOMContentLoaded', () => {
        const formSend = document.getElementById('form_send_komentar');
        formSend?.addEventListener('submit', async (e) => {
            e.preventDefault();
            await App.submitAjaxForm(formSend, {
                url: '{{ route('forum-interaksi.send-komentar') }}',
                method: 'POST',
                onSuccess: () => {
                    formSend.reset();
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

    window.addEventListener('forum-komentar-updated', (e) => {
        const count = e.detail?.count;
        if (typeof count !== 'number') return;

        document.querySelectorAll('[data-forum-komentar-count]').forEach((el) => {
            const suffix = el.dataset.suffix || '';
            el.textContent = suffix ? `${count} ${suffix}` : String(count);
        });

        const subtitleEl = document.querySelector('#card_forum_komentar .kt-card-header .text-muted-foreground');
        if (subtitleEl) {
            subtitleEl.textContent = `${count} tanggapan`;
        }
    });

    window.cancelReply = () => {
        if (activeReplySlotId !== null) {
            const activeSlot = document.querySelector(`[data-reply-slot="${activeReplySlotId}"]`);
            if (activeSlot) {
                activeSlot.innerHTML = '';
                activeSlot.classList.add('hidden');
            }
            activeReplySlotId = null;
        }
    };

    window.replyKomentar = (triggerOrParentId, authorNameArg = '') => {
        let slotId = triggerOrParentId;
        let parentId = triggerOrParentId;
        let authorName = authorNameArg;

        if (triggerOrParentId instanceof HTMLElement) {
            slotId = triggerOrParentId.dataset.slotId || triggerOrParentId.dataset.parentId;
            parentId = triggerOrParentId.dataset.parentId;
            authorName = triggerOrParentId.dataset.authorName || 'Pengguna';
        }

        const slot = document.querySelector(`[data-reply-slot="${slotId}"]`);
        const template = document.getElementById('template_reply_komentar');
        if (!slot || !template) return;

        if (String(activeReplySlotId) === String(slotId) && slot.querySelector('[data-reply-form]')) {
            const targetEl = slot.querySelector('[data-reply-target-name]');
            if (targetEl) targetEl.textContent = authorName;
            slot.querySelector('[data-reply-input]')?.focus({ preventScroll: true });
            return;
        }

        cancelReply();

        const fragment = template.content.cloneNode(true);
        const parentInput = fragment.querySelector('[data-reply-parent-id]');
        const targetEl = fragment.querySelector('[data-reply-target-name]');

        if (parentInput) parentInput.value = parentId;
        if (targetEl) targetEl.textContent = authorName;

        slot.innerHTML = '';
        slot.appendChild(fragment);
        slot.classList.remove('hidden');
        activeReplySlotId = slotId;

        const mountedForm = slot.querySelector('[data-reply-form]');
        const mountedTextarea = slot.querySelector('[data-reply-input]');

        mountedForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            await App.submitAjaxForm(mountedForm, {
                url: '{{ route('forum-interaksi.send-komentar') }}',
                method: 'POST',
                onSuccess: () => {
                    cancelReply();
                    if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
                },
            });
        });

        requestAnimationFrame(() => {
            mountedTextarea?.focus({ preventScroll: true });
            const rect = slot.getBoundingClientRect();
            if (rect.bottom > window.innerHeight - 16 || rect.top < 80) {
                slot.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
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
                if (String(activeReplySlotId) === String(id)) {
                    activeReplySlotId = null;
                }
                if (window.Livewire) window.Livewire.dispatch('refresh', { forumId: FORUM_ID });
            },
        });
    };
</script>
