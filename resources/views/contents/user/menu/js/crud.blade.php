<script>
const toggleMenuSectionFields = () => {
    const isSection = document.getElementById('menuSection')?.value === '1';
    const wrapper = document.getElementById('menu_item_only_fields');
    if (wrapper) {
        wrapper.classList.toggle('hidden', isSection);
    }
};

const loadParentMenuOptions = async (selectedId = 0, excludeId = null) => {
    const select = document.getElementById('parentMenu');
    select.innerHTML = '<option value="0">— Menu Utama (Root) —</option>';
    try {
        const res = await fetch('{{ route('menu.select-parent') }}', { headers: { Accept: 'application/json' } });
        const data = await res.json();
        (data.response || []).forEach((item) => {
            if (excludeId !== null && Number(item.id) === Number(excludeId)) return;
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.nama_menu;
            if (Number(selectedId) === Number(item.id)) opt.selected = true;
            select.appendChild(opt);
        });
        if (window.App?.syncSelect) {
            App.syncSelect(select, true);
        }
        if (window.App?.setSelectValue) {
            App.setSelectValue(select, String(selectedId || 0));
        }
    } catch {}
};

document.addEventListener('DOMContentLoaded', () => {
    const sectionSelect = document.getElementById('menuSection');
    const urlPicker = document.getElementById('urlMenuPicker');
    const urlInput = document.getElementById('urlMenu');

    if (sectionSelect) {
        sectionSelect.addEventListener('change', toggleMenuSectionFields);
    }

    if (urlPicker && urlInput) {
        urlPicker.addEventListener('change', () => {
            if (urlPicker.value) {
                urlInput.value = urlPicker.value;
            }
        });
    }

    const formMenu = document.getElementById('form_menu');
    formMenu.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('menu_id').value;
        await App.submitAjaxForm(formMenu, {
            url: id ? `{{ url('menu') }}/${id}/update` : '{{ route('menu.store') }}',
            method: id ? 'PUT' : 'POST',
            tableSelector: '#table_menu',
            modalId: 'modal_menu',
        });
    });
});

window.openMenuModal = async () => {
    const form = document.getElementById('form_menu');
    form.reset();
    App.clearFormErrors(form);
    document.getElementById('menu_id').value = '';
    document.getElementById('urlMenu').value = '#';
    document.getElementById('urutanMenu').value = '1';
    App.setSelectValue?.('#menuSection', '0');
    App.setSelectValue?.('#urlMenuPicker', '#');
    App.setSelectValue?.('#permissionList', []);
    toggleMenuSectionFields();
    window.syncMenuIconPreview?.('');
    document.querySelector('#modal_menu [data-modal-title]').textContent = 'Tambah Menu';
    await loadParentMenuOptions(0);
    App.openModal('modal_menu');
};

window.editMenu = async (id) => {
    const form = document.getElementById('form_menu');
    App.clearFormErrors(form);
    const res = await fetch(`{{ url('menu') }}/${id}/edit`, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    if (!res.ok || !data.response) {
        App.toast('error', data.message || 'Gagal memuat data menu');
        return;
    }

    const m = data.response;
    await loadParentMenuOptions(m.parent_menu || 0, m.id);
    document.getElementById('menu_id').value = m.id;
    document.getElementById('namaMenu').value = m.nama_menu || '';
    App.setSelectValue?.('#menuSection', String(m.section_menu ?? 0));
    document.getElementById('urlMenu').value = m.url || '#';
    document.getElementById('urlParam').value = m.url_param || '';
    document.getElementById('iconMenu').value = m.icon || '';
    document.getElementById('urutanMenu').value = m.urutan ?? 1;

    const picker = document.getElementById('urlMenuPicker');
    if (picker && Array.from(picker.options).some((opt) => opt.value === (m.url || '#'))) {
        App.setSelectValue?.(picker, m.url || '#');
    }

    const permIds = (m.permissions || []).map((p) => Number(p.id));
    App.setSelectValue?.(document.getElementById('permissionList'), permIds);
    toggleMenuSectionFields();
    window.syncMenuIconPreview?.(m.icon || '');

    document.querySelector('#modal_menu [data-modal-title]').textContent = 'Ubah Menu';
    App.openModal('modal_menu');
};
</script>
