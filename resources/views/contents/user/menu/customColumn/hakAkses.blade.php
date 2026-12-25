<div class="flex flex-wrap gap-1 max-w-[235px] overflow-hidden">
    @forelse($menu->permissions->take(2) as $perm)
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary max-w-[215px] truncate inline-block"
              title="{{ $perm->name }}">
            {{ $perm->name }}
        </span>
    @empty
        <span class="text-xs text-muted-foreground">—</span>
    @endforelse
    @if($menu->permissions->count() > 2)
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary"
              title="{{ $menu->permissions->skip(2)->pluck('name')->implode(', ') }}">
            +{{ $menu->permissions->count() - 2 }} lainnya
        </span>
    @endif
</div>
