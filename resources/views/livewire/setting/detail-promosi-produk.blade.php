<div class="flex flex-col gap-5">
    @if($promosiProduk)
        @php
            $waNumber = '6281215177755';
            $waText = urlencode('Halo Tim Jaya Institute Indonesia, saya tertarik dengan program "' . $promosiProduk->judul . '" yang tampil di TargetKu. Mohon informasi jadwal dan penawarannya.');
        @endphp

        @if($promosiProduk->nama_thumbnail)
            <div class="rounded-xl overflow-hidden border border-border bg-muted/20">
                <img src="{{ route('promosi-produk.thumbnail.show', $promosiProduk->nama_thumbnail) }}"
                     alt="{{ $promosiProduk->judul }}"
                     class="w-full max-h-64 object-cover" />
            </div>
        @else
            <div class="relative isolate rounded-xl overflow-hidden bg-[#1E2B4B] dark:bg-[#10182B] p-6 text-white">
                <div class="absolute inset-0 opacity-[0.07]"
                     style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
                <div class="absolute left-0 top-5 bottom-5 w-1 rounded-r-full bg-[#F5B818]"></div>
                <div class="relative z-[1] flex items-center justify-between gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[#F5B818] text-[#141B2D] px-2.5 py-1 text-xs font-semibold">
                        <i class="ki-filled ki-discount text-xs"></i>
                        Penawaran Resmi TargetKu
                    </span>
                    <span class="text-xs text-white/65 tabular-nums">{{ $promosiProduk->tanggal_promosi }}</span>
                </div>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <h3 class="text-lg font-semibold text-foreground leading-snug">{{ $promosiProduk->judul }}</h3>
            <span class="text-xs text-muted-foreground tabular-nums">Dipublikasikan {{ $promosiProduk->tanggal_promosi }} &middot; Jaya Institute Indonesia</span>
        </div>

        <div class="text-sm text-secondary-foreground leading-relaxed whitespace-pre-line">
            {{ $promosiProduk->deskripsi }}
        </div>

        <div class="rounded-xl border border-border bg-muted/30 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col gap-0.5">
                <span class="text-xs font-semibold text-foreground">Tertarik dengan program ini?</span>
                <span class="text-xs text-muted-foreground">Diskusikan kebutuhan instansi Anda bersama tim konsultan kami.</span>
            </div>
            <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
               target="_blank"
               rel="noopener noreferrer"
               class="kt-btn kt-btn-primary kt-btn-sm shrink-0">
                <i class="ki-filled ki-whatsapp text-sm"></i>
                Hubungi Tim Kami
            </a>
        </div>
    @else
        <div class="py-10 text-center text-sm text-muted-foreground">
            Memuat detail promosi produk...
        </div>
    @endif
</div>
