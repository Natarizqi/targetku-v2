<div class="flex flex-col gap-4">
    @if($premiumBonus)
        @if($premiumBonus->nama_thumbnail)
            <div class="rounded-lg overflow-hidden border border-border bg-muted/20">
                <img src="{{ route('premium-bonus.thumbnail.show', $premiumBonus->nama_thumbnail) }}"
                     alt="{{ $premiumBonus->judul }}"
                     class="w-full max-h-64 object-cover" />
            </div>
        @endif

        <div class="flex items-start justify-between gap-3">
            <div class="flex flex-col gap-1">
                <h3 class="text-base font-semibold text-foreground">{{ $premiumBonus->judul }}</h3>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $premiumBonus->tanggal_bonus }}</span>
            </div>
            {!! $premiumBonus->bonus_unggulan_show !!}
        </div>

        <div class="text-sm text-secondary-foreground leading-relaxed whitespace-pre-line">
            {{ $premiumBonus->deskripsi }}
        </div>

        @if($premiumBonus->lampiranFile && $premiumBonus->lampiranFile->isNotEmpty())
            <div class="flex flex-col gap-2 pt-3 border-t border-border">
                <span class="text-xs font-semibold text-foreground">File Lampiran</span>
                @foreach($premiumBonus->lampiranFile as $file)
                    <a href="{{ route('premium-bonus.lampian-file-main.show', $file->nama_dokumen) }}"
                       target="_blank"
                       class="flex items-center justify-between gap-2 rounded-lg border border-border px-3 py-2 hover:bg-accent/50 transition-colors">
                        <div class="flex items-center gap-2 min-w-0">
                            <i class="ki-filled ki-document text-primary text-base shrink-0"></i>
                            <span class="text-xs font-medium text-foreground truncate">{{ $file->nama_dokumen }}</span>
                        </div>
                        <span class="text-[11px] text-muted-foreground tabular-nums shrink-0">{{ $file->ukuran_dokumen_human }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    @else
        <div class="py-8 text-center text-sm text-muted-foreground">
            Memuat detail premium bonus...
        </div>
    @endif
</div>
