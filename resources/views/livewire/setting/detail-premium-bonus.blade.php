<div class="flex flex-col gap-5">
    @if($premiumBonus)
        @if($premiumBonus->nama_thumbnail)
            <div class="rounded-xl overflow-hidden border border-border bg-muted/20">
                <img src="{{ route('premium-bonus.thumbnail.show', $premiumBonus->nama_thumbnail) }}"
                     alt="{{ $premiumBonus->judul }}"
                     class="w-full max-h-64 object-cover" />
            </div>
        @else
            <div class="relative rounded-xl overflow-hidden bg-[#16223B] dark:bg-[#0F172A] p-5 text-white">
                <div class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full bg-[#F5B818]"></div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[#F5B818] text-[#141B2D] px-2.5 py-1 text-xs font-semibold">
                        <i class="ki-filled ki-gift text-xs"></i>
                        {{ $premiumBonus->unggulan === 'ya' ? 'Bonus Unggulan' : 'Premium Bonus' }}
                    </span>
                    <span class="text-xs text-white/65 tabular-nums">{{ $premiumBonus->tanggal_bonus }}</span>
                </div>
            </div>
        @endif

        <div class="flex flex-col gap-1">
            <h3 class="text-lg font-semibold text-foreground leading-snug">{{ $premiumBonus->judul }}</h3>
            <span class="text-xs text-muted-foreground tabular-nums">Dipublikasikan {{ $premiumBonus->tanggal_bonus }} &middot; Khusus Pengguna Terdaftar TargetKu</span>
        </div>

        <div class="text-sm text-secondary-foreground leading-relaxed whitespace-pre-line">
            {{ $premiumBonus->deskripsi }}
        </div>

        @if($premiumBonus->lampiranFile && $premiumBonus->lampiranFile->isNotEmpty())
            <div class="flex flex-col gap-2.5 pt-4 border-t border-border">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-foreground">File Materi Siap Unduh</span>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $premiumBonus->lampiranFile->count() }} berkas</span>
                </div>
                @foreach($premiumBonus->lampiranFile as $file)
                    @php
                        $ext = strtoupper((string) ($file->type_dokumen ?: pathinfo((string) $file->nama_dokumen, PATHINFO_EXTENSION) ?: 'FILE'));
                    @endphp
                    <a href="{{ route('premium-bonus.lampian-file-main.show', $file->nama_dokumen) }}"
                       target="_blank"
                       class="group flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/20 hover:border-primary/50 hover:bg-accent/50 px-3.5 py-2.5 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary shrink-0 tabular-nums">{{ $ext }}</span>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs font-semibold text-foreground truncate group-hover:text-primary transition-colors">{{ $file->nama_dokumen }}</span>
                                <span class="text-[11px] text-muted-foreground tabular-nums">{{ $file->ukuran_dokumen_human }}</span>
                            </div>
                        </div>
                        <span class="kt-btn kt-btn-outline kt-btn-xs shrink-0">
                            <i class="ki-filled ki-file-down text-xs"></i>
                            Unduh
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    @else
        <div class="py-10 text-center text-sm text-muted-foreground">
            Memuat detail premium bonus...
        </div>
    @endif
</div>
