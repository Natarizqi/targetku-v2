<div class="flex flex-col gap-4">
    @if($promosiProduk)
        @if($promosiProduk->nama_thumbnail)
            <div class="rounded-lg overflow-hidden border border-border bg-muted/20">
                <img src="{{ route('promosi-produk.thumbnail.show', $promosiProduk->nama_thumbnail) }}"
                     alt="{{ $promosiProduk->judul }}"
                     class="w-full max-h-64 object-cover" />
            </div>
        @endif

        <div class="flex flex-col gap-1">
            <h3 class="text-base font-semibold text-foreground">{{ $promosiProduk->judul }}</h3>
            <span class="text-xs text-muted-foreground tabular-nums">{{ $promosiProduk->tanggal_promosi }}</span>
        </div>

        <div class="text-sm text-secondary-foreground leading-relaxed whitespace-pre-line">
            {{ $promosiProduk->deskripsi }}
        </div>
    @else
        <div class="py-8 text-center text-sm text-muted-foreground">
            Memuat detail promosi produk...
        </div>
    @endif
</div>
