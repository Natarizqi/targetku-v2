<div>
    @if(!empty($loadingData))
        <div class="text-xs text-muted-foreground py-6 text-center">Memuat rencana aktifitas...</div>
    @elseif(!empty($pekerjaan) && $pekerjaan->isNotEmpty())
        <div class="divide-y divide-border">
            @foreach($pekerjaan as $item)
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-foreground truncate">{{ $item->judul }}</div>
                        <div class="text-xs text-muted-foreground tabular-nums">
                            {{ $item->leader->nama_lengkap ?? '-' }} · {{ $item->batas_waktu_human }}
                        </div>
                    </div>
                    <span class="text-xs font-medium text-mono tabular-nums shrink-0">{{ $item->anggaran_format_human }}</span>
                </div>
            @endforeach
        </div>
    @else
        <x-empty-state icon="ki-filled ki-calendar" title="Belum ada rencana aktifitas" />
    @endif
</div>
