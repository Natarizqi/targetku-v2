<div class="flex flex-col gap-4">
    @forelse($komentar as $item)
        <div class="rounded-lg border border-border p-4 flex flex-col gap-3">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-medium text-mono">{{ $item->user->name ?? 'Pengguna' }}</div>
                    <div class="text-[11px] text-muted-foreground tabular-nums">
                        {{ $item->created_at?->diffForHumans() }}
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <button type="button" onclick="replyKomentar({{ $item->id }}, '{{ e($item->user->name ?? 'Pengguna') }}')" class="text-primary hover:underline">
                        Balas
                    </button>
                    @if(auth()->id() === $item->user_id)
                        <button type="button" onclick="editKomentar({{ $item->id }})" class="text-secondary-foreground hover:text-foreground">Ubah</button>
                        <button type="button" onclick="hapusKomentar({{ $item->id }})" class="text-destructive hover:underline">Hapus</button>
                    @endif
                </div>
            </div>

            <div class="text-sm text-foreground leading-relaxed whitespace-pre-line">{{ $item->komentar }}</div>

            @if($item->child && $item->child->isNotEmpty())
                <div class="ps-4 ms-2 border-s-2 border-border flex flex-col gap-3 pt-1">
                    @foreach($item->child as $reply)
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-medium text-mono">{{ $reply->user->name ?? 'Pengguna' }}</span>
                                <div class="flex items-center gap-2 text-[11px]">
                                    <span class="text-muted-foreground">{{ $reply->created_at?->diffForHumans() }}</span>
                                    @if(auth()->id() === $reply->user_id)
                                        <button type="button" onclick="editKomentar({{ $reply->id }})" class="text-secondary-foreground hover:text-foreground">Ubah</button>
                                        <button type="button" onclick="hapusKomentar({{ $reply->id }})" class="text-destructive hover:underline">Hapus</button>
                                    @endif
                                </div>
                            </div>
                            <div class="text-xs text-foreground leading-relaxed whitespace-pre-line">{{ $reply->komentar }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p class="text-sm text-muted-foreground">Belum ada komentar. Jadilah yang pertama menanggapi topik ini.</p>
    @endforelse
</div>
