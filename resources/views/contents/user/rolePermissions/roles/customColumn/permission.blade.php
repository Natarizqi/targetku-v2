@php
    $permCount = (int) ($role->permissions_count ?? 0);
@endphp
<button type="button"
        onclick="openRolePermissionModal({{ $role->id }}, '{{ e($role->name) }}')"
        class="kt-btn kt-btn-outline kt-btn-xs inline-flex items-center gap-1.5">
    <i class="ki-filled ki-shield-tick text-xs"></i>
    <span>Atur Permission</span>
    <span class="kt-badge kt-badge-xs kt-badge-light {{ $permCount > 0 ? 'kt-badge-primary' : 'kt-badge-secondary' }}">{{ $permCount }}</span>
</button>
