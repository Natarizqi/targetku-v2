<script>
const updateRolePermissionCounter = () => {
    const all = document.querySelectorAll('#form_role_permission input[name="permission[]"]');
    const checked = document.querySelectorAll('#form_role_permission input[name="permission[]"]:checked');
    const counter = document.getElementById('role_permission_counter');
    if (counter) {
        counter.textContent = `${checked.length} / ${all.length} dipilih`;
    }
};

const filterRolePermissions = (rawQuery = '') => {
    const q = rawQuery.trim().toLowerCase();
    const cards = document.querySelectorAll('#form_role_permission [data-group-card]');
    let visibleGroups = 0;

    cards.forEach((card) => {
        const groupName = (card.dataset.groupName || '').toLowerCase();
        const groupMatches = q === '' || groupName.includes(q);
        const items = card.querySelectorAll('[data-perm-item]');
        let visibleItems = 0;

        items.forEach((item) => {
            const permName = (item.dataset.permName || '').toLowerCase();
            const show = groupMatches || permName.includes(q);
            item.classList.toggle('hidden', !show);
            if (show) visibleItems++;
        });

        const showCard = groupMatches || visibleItems > 0;
        card.classList.toggle('hidden', !showCard);
        if (showCard) visibleGroups++;
    });

    const emptyNotice = document.getElementById('role_permission_empty_search');
    if (emptyNotice) {
        emptyNotice.classList.toggle('hidden', visibleGroups > 0 || cards.length === 0);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const formRolePerm = document.getElementById('form_role_permission');
    const searchInput = document.getElementById('search_role_permission');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            filterRolePermissions(e.target.value);
        });
    }

    formRolePerm.addEventListener('change', (e) => {
        if (e.target && e.target.name === 'permission[]') {
            updateRolePermissionCounter();
        }
    });

    formRolePerm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const roleId = document.getElementById('perm_role_id').value;
        if (!roleId) return;

        await App.submitAjaxForm(formRolePerm, {
            url: `{{ url('role') }}/${roleId}/permission/store`,
            method: 'POST',
            tableSelector: '#table_role',
            modalId: 'modal_role_permission',
        });
    });

    updateRolePermissionCounter();
});

window.openRolePermissionModal = async (roleId, roleName = '') => {
    document.getElementById('perm_role_id').value = roleId;
    document.querySelector('#modal_role_permission [data-modal-title]').textContent = `Permission Role — ${roleName}`;

    const searchInput = document.getElementById('search_role_permission');
    if (searchInput) {
        searchInput.value = '';
        filterRolePermissions('');
    }

    toggleAllRolePermissions(false);

    try {
        const res = await fetch(`{{ url('role') }}/${roleId}/list-permission`, { headers: { Accept: 'application/json' } });
        const data = await res.json();
        const activeNames = (data.response || []).map((p) => p.name);
        document.querySelectorAll('#form_role_permission input[name="permission[]"]').forEach((cb) => {
            cb.checked = activeNames.includes(cb.value);
        });
    } catch {
        App.toast('error', 'Gagal memuat daftar permission role');
    }

    updateRolePermissionCounter();
    App.openModal('modal_role_permission');
};

window.toggleAllRolePermissions = (checked) => {
    document.querySelectorAll('#form_role_permission input[name="permission[]"]').forEach((cb) => {
        cb.checked = checked;
    });
    updateRolePermissionCounter();
};

window.toggleVisibleRolePermissions = (checked) => {
    document.querySelectorAll('#form_role_permission [data-perm-item]:not(.hidden) input[name="permission[]"]').forEach((cb) => {
        if (!cb.closest('[data-group-card]')?.classList.contains('hidden')) {
            cb.checked = checked;
        }
    });
    updateRolePermissionCounter();
};

window.toggleGroupPermissions = (groupId, checked) => {
    document.querySelectorAll(`#form_role_permission input[data-group-id="${groupId}"]`).forEach((cb) => {
        if (!cb.closest('[data-perm-item]')?.classList.contains('hidden')) {
            cb.checked = checked;
        }
    });
    updateRolePermissionCounter();
};
</script>
