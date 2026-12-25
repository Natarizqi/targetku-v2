<div class="flex flex-wrap gap-1 max-w-[260px]">
    @forelse($menu->permissions->take(4) as $perm)
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">{{ $perm->name }}</span>
    @empty
        <span class="text-xs text-muted-foreground">—</span>
    @endforelse
    @if($menu->permissions->count() > 4)
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary">+{{ $menu->permissions->count() - 4 }}</span>
    @endif
</div>
