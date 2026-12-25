<div class="flex flex-col gap-4">
    @if($mode === 'list')
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <label class="kt-input w-full sm:max-w-xs">
                <i class="ki-filled ki-magnifier"></i>
                <input type="text" wire:model.live.debounce.350ms="search" placeholder="Cari promosi produk..." />
            </label>
            <span class="text-xs text-muted-foreground tabular-nums">{{ $promosiProduk->total() }} promosi</span>
        </div>
    @endif

    @if($promosiProduk->count() > 0)
        <div class="grid grid-cols-1 {{ $mode === 'list' ? 'md:grid-cols-2 lg:grid-cols-3' : 'md:grid-cols-2' }} gap-4">
            @foreach($promosiProduk as $item)
                <div class="kt-card overflow-hidden flex flex-col justify-between">
                    <div>
                        @if($item->nama_thumbnail)
                            <div class="h-40 bg-muted/30 overflow-hidden border-b border-border">
                                <img src="{{ route('promosi-produk.thumbnail.show', $item->nama_thumbnail) }}"
                                     alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover" />
                            </div>
                        @endif
                        <div class="p-4 flex flex-col gap-1.5">
                            <span class="text-xs text-muted-foreground tabular-nums">{{ $item->tanggal_promosi }}</span>
                            <h4 class="text-sm font-semibold text-foreground line-clamp-2">{{ $item->judul }}</h4>
                            <p class="text-xs text-secondary-foreground line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}
                            </p>
                        </div>
                    </div>
                    <div class="px-4 py-3 border-t border-border flex justify-end">
                        <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="detailPromosi({{ $item->id }})">
                            Lihat Detail
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        @if($mode === 'list')
            <div class="pt-2">{{ $promosiProduk->links() }}</div>
        @endif
    @else
        <x-empty-state icon="ki-filled ki-discount"
                       title="Belum ada promosi produk"
                       description="Materi promosi produk terbaru akan tampil di sini." />
    @endif
</div>
