<div>
    @if(!empty($loadingData))
        <div class="text-xs text-muted-foreground py-6 text-center">Memuat data pekerjaan...</div>
    @elseif(!empty($pekerjaan) && $pekerjaan->isNotEmpty())
        <div class="divide-y divide-border">
            @foreach($pekerjaan as $item)
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-foreground truncate">{{ $item->judul }}</div>
                        <div class="text-xs text-muted-foreground tabular-nums">
                            {{ $item->leader->nama_lengkap ?? '-' }} · Batas {{ $item->batas_waktu_human }}
                        </div>
                    </div>
                    <div class="shrink-0">{!! $item->status_pekerjaan_human !!}</div>
                </div>
            @endforeach
        </div>
    @else
        <x-empty-state icon="ki-filled ki-briefcase" title="Belum ada pekerjaan" />
    @endif
</div>
