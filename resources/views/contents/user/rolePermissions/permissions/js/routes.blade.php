<script>
let activePermissionId = null;
let routeTableInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    const formAddRoute = document.getElementById('form_add_route_perm');
    formAddRoute.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activePermissionId) return;
        const ok = await App.submitAjaxForm(formAddRoute, {
            url: `{{ url('permission') }}/${activePermissionId}/route-permission/store`,
            method: 'POST',
            tableSelector: '#table_permission_routes',
        });
        if (ok !== false) {
            App.setSelectValue?.('#routePermissionSelect', '');
            window.permissionTable?.ajax.reload(null, false);
        }
    });
});

window.openPermissionRoutesModal = (permissionId, permissionName = '') => {
    activePermissionId = permissionId;
    document.querySelector('#modal_permission_routes [data-modal-title]').textContent = `Route Permission — ${permissionName}`;
    App.setSelectValue?.('#routePermissionSelect', '');

    App.openModal('modal_permission_routes');

    const dtUrl = `{{ url('permission-datatable') }}/${permissionId}/list-route-permission`;
    requestAnimationFrame(() => {
        if (routeTableInstance) {
            routeTableInstance.ajax.url(dtUrl).load(() => routeTableInstance.columns.adjust());
        } else {
            routeTableInstance = $('#table_permission_routes').DataTable({
                autoWidth: false,
                ajax: { url: dtUrl, type: 'POST' },
                columns: [
                    { data: 'url', name: 'name' },
                    { data: 'keteranganUrl', name: 'keterangan' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                drawCallback: () => routeTableInstance?.columns.adjust(),
            });
        }
    });
};

window.deleteAssignedRoutePermission = (routePermissionId) => {
    if (!activePermissionId) return;
    App.confirmDelete(`{{ url('permission') }}/${activePermissionId}/route-permission/${routePermissionId}/destroy`, {
        title: 'Lepas route dari permission?',
        tableSelector: '#table_permission_routes',
        onSuccess: () => window.permissionTable?.ajax.reload(null, false),
    });
};
</script>
