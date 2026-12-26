<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_paket_subscribe');
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('paket_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('setting/paket-subscribe') }}/${id}/update` : '{{ route('setting.paket-subscribe.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#paket-subscribe-table',
            modalId: 'modal_paket_subscribe',
        });
    });
});

window.openPaketModal = () => {
    const form = document.getElementById('form_paket_subscribe');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('paket_id').value = '';
    document.querySelector('#modal_paket_subscribe [data-modal-title]').textContent = 'Tambah Paket Subscribe';
    App.openModal('modal_paket_subscribe');
};

window.editPaketSubscribe = async (id) => {
    const form = document.getElementById('form_paket_subscribe');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('setting/paket-subscribe') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data paket');
        return;
    }

    document.getElementById('paket_id').value = id;
    document.getElementById('namaPaket').value = data.response.nama_paket || '';
    document.getElementById('lamaMasaSubscribe').value = data.response.lama_masa_subscribe || '';
    document.querySelector('#modal_paket_subscribe [data-modal-title]').textContent = 'Ubah Paket Subscribe';
    App.openModal('modal_paket_subscribe');
};
</script>
