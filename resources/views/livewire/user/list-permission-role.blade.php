<div class="grid sm:grid-cols-2 gap-4">
    @forelse($listPermission as $grup)
        <div class="rounded-lg border border-border p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2 pb-2 border-b border-border">
                <span class="text-sm font-medium text-mono">{{ $grup->name }}</span>
                <div class="flex items-center gap-1.5 text-xs">
                    <button type="button" class="text-primary hover:underline" onclick="toggleGroupPermissions({{ $grup->id }}, true)">Semua</button>
                    <span class="text-muted-foreground">/</span>
                    <button type="button" class="text-muted-foreground hover:text-foreground" onclick="toggleGroupPermissions({{ $grup->id }}, false)">Batal</button>
                </div>
            </div>
            <div class="flex flex-col gap-2">
                @forelse($grup->permissions as $perm)
                    <label class="kt-label gap-2 cursor-pointer">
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
