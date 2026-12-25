<div class="flex flex-wrap gap-1">
    @forelse($user->roles as $roleItem)
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">{{ $roleItem->name }}</span>
    @empty
        <span class="text-xs text-muted-foreground">Belum diatur</span>
    @endforelse
</div>
