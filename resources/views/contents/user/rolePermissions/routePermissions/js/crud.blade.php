<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_route_permission');
    const picker = document.getElementById('unregisteredRoutePicker');
    const routeInput = document.getElementById('permissionRoute');
    const ketInput = document.getElementById('keterangan');

    if (picker) {
        picker.addEventListener('change', () => {
            const val = picker.value;
            if (!val) return;
            routeInput.value = val;
            if (!ketInput.value.trim()) {
                const selectedOpt = picker.options[picker.selectedIndex];
                const method = selectedOpt?.dataset?.method || '';
                const uri = selectedOpt?.dataset?.uri || '';
                ketInput.value = method && uri ? `Akses ${method} ${uri}` : `Akses route ${val}`;
            }
        });
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('route_perm_id').value;
        await App.submitAjaxForm(form, {
            url: id ? `{{ url('route-permission') }}/${id}/update` : '{{ route('route-permission.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_route_permission',
            modalId: 'modal_route_permission',
        });
    });
});

window.openRoutePermModal = () => {
    const form = document.getElementById('form_route_permission');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('route_perm_id').value = '';
    const pickerWrap = document.getElementById('unregistered_route_picker_wrap');
    if (pickerWrap) {
        pickerWrap.classList.remove('hidden');
        const picker = document.getElementById('unregisteredRoutePicker');
        if (picker && window.App?.setSelectValue) {
            App.setSelectValue(picker, '');
        }
    }
    document.querySelector('#modal_route_permission [data-modal-title]').textContent = 'Tambah Route Permission';
    App.openModal('modal_route_permission');
};

window.editRoutePermission = async (id) => {
    const form = document.getElementById('form_route_permission');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('route-permission') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data');
        return;
    }

    const pickerWrap = document.getElementById('unregistered_route_picker_wrap');
    if (pickerWrap) pickerWrap.classList.add('hidden');

    document.getElementById('route_perm_id').value = data.response.id;
    document.getElementById('permissionRoute').value = data.response.name || '';
    document.getElementById('keterangan').value = data.response.keterangan || '';
    document.querySelector('#modal_route_permission [data-modal-title]').textContent = 'Ubah Route Permission';
    App.openModal('modal_route_permission');
};
</script>
