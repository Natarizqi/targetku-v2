@php
    $routeCount = (int) ($permission->route_permissions_count ?? 0);
@endphp
<button type="button"
        onclick="openPermissionRoutesModal({{ $permission->id }}, '{{ e($permission->name) }}')"
        class="kt-btn kt-btn-outline kt-btn-xs inline-flex items-center gap-1.5">
    <i class="ki-filled ki-route text-xs"></i>
    <span>Kelola Route</span>
    <span class="kt-badge kt-badge-xs kt-badge-light {{ $routeCount > 0 ? 'kt-badge-primary' : 'kt-badge-warning' }}">{{ $routeCount }}</span>
</button>
