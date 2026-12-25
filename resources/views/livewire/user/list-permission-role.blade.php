<div class="grid sm:grid-cols-2 gap-4">
    @forelse($listPermission as $grup)
        <div class="rounded-lg border border-border p-4 flex flex-col gap-3"
             data-group-card
             data-group-name="{{ $grup->name }}">
            <div class="flex items-center justify-between gap-2 pb-2 border-b border-border">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-sm font-medium text-mono truncate">{{ $grup->name }}</span>
                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary shrink-0">{{ $grup->permissions->count() }}</span>
                </div>
                <div class="flex items-center gap-1.5 text-xs shrink-0">
                    <button type="button" class="text-primary hover:underline" onclick="toggleGroupPermissions({{ $grup->id }}, true)">Semua</button>
                    <span class="text-muted-foreground">/</span>
                    <button type="button" class="text-muted-foreground hover:text-foreground" onclick="toggleGroupPermissions({{ $grup->id }}, false)">Batal</button>
                </div>
            </div>
            <div class="flex flex-col gap-2">
                @forelse($grup->permissions as $perm)
                    <label class="kt-label gap-2 cursor-pointer"
                           data-perm-item
                           data-perm-name="{{ $perm->name }}">
                        <input type="checkbox"
                               class="kt-checkbox kt-checkbox-sm"
                               name="permission[]"
                               value="{{ $perm->name }}"
                               data-group-id="{{ $grup->id }}" />
                        <span class="text-xs text-foreground">{{ $perm->name }}</span>
                    </label>
                @empty
                    <span class="text-xs text-muted-foreground">Belum ada permission pada grup ini.</span>
                @endforelse
            </div>
        </div>
    @empty
        <div class="sm:col-span-2">
            <x-empty-state title="Belum ada grup permission" description="Tambahkan grup dan permission terlebih dahulu." />
        </div>
    @endforelse
</div>
