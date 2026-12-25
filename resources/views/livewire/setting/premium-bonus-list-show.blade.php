<div class="flex flex-col gap-4">
    @if($mode === 'list')
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <label class="kt-input w-full sm:max-w-xs">
                <i class="ki-filled ki-magnifier"></i>
                <input type="text" wire:model.live.debounce.350ms="search" placeholder="Cari premium bonus..." />
            </label>
            <span class="text-xs text-muted-foreground tabular-nums">{{ $premiumBonus->total() }} bonus</span>
        </div>
    @endif

    @if($premiumBonus->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($premiumBonus as $item)
                <div class="kt-card overflow-hidden flex flex-col justify-between">
                    <div>
                        @if($item->nama_thumbnail)
                            <div class="h-40 bg-muted/30 overflow-hidden border-b border-border">
                                <img src="{{ route('premium-bonus.thumbnail.show', $item->nama_thumbnail) }}"
                                     alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover" />
                            </div>
                        @endif
                        <div class="p-4 flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs text-muted-foreground tabular-nums">{{ $item->tanggal_bonus }}</span>
                                @if($item->unggulan === 'ya')
                                    <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary">Unggulan</span>
                                @endif
                            </div>
                            <h4 class="text-sm font-semibold text-foreground line-clamp-2">{{ $item->judul }}</h4>
                            <p class="text-xs text-secondary-foreground line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}
                            </p>
                        </div>
                    </div>
                    <div class="px-4 py-3 border-t border-border flex justify-end">
                        <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="detailBonus({{ $item->id }})">
                            Lihat Detail
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        @if($mode === 'list')
            <div class="pt-2">{{ $premiumBonus->links() }}</div>
        @endif
    @else
        <x-empty-state icon="ki-filled ki-gift"
                       title="Belum ada premium bonus"
                       description="Materi bonus eksklusif akan ditampilkan di sini." />
    @endif
</div>
