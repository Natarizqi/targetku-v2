<div class="flex flex-col gap-5">
    @if($panduanSistem)
        @if($panduanSistem->nama_thumbnail)
            <div class="rounded-xl overflow-hidden border border-border bg-muted/20">
                <img src="{{ route('panduan-sistem.thumbnail.show', $panduanSistem->nama_thumbnail) }}"
                     alt="{{ $panduanSistem->judul }}"
                     class="w-full max-h-64 object-cover" />
            </div>
        @else
            <div class="relative isolate rounded-xl overflow-hidden bg-[#1E2B4B] dark:bg-[#10182B] p-5 text-white">
                <div class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full bg-[#F5B818]"></div>
                <div class="relative z-[1] flex items-center justify-between gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-white/12 border border-white/15 px-2.5 py-1 text-xs font-medium text-white">
                        <i class="ki-filled ki-book-open text-xs text-[#F5B818]"></i>
                        Dokumentasi TargetKu
                    </span>
                    <span class="text-xs text-white/65 tabular-nums">{{ $panduanSistem->tanggal_bonus }}</span>
                </div>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <h3 class="text-lg font-semibold text-foreground leading-snug">{{ $panduanSistem->judul }}</h3>
            <span class="text-xs text-muted-foreground tabular-nums">Diperbarui {{ $panduanSistem->tanggal_bonus }}</span>
        </div>

        <div class="text-sm text-secondary-foreground leading-relaxed whitespace-pre-line">
            {{ $panduanSistem->deskripsi }}
        </div>

        @if($panduanSistem->lampiranFile && $panduanSistem->lampiranFile->isNotEmpty())
            <div class="flex flex-col gap-2.5 pt-4 border-t border-border">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-foreground">Berkas Panduan Siap Unduh</span>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $panduanSistem->lampiranFile->count() }} file</span>
                </div>
                @foreach($panduanSistem->lampiranFile as $file)
                    @php
                        $ext = strtoupper((string) ($file->type_dokumen ?: pathinfo((string) $file->nama_dokumen, PATHINFO_EXTENSION) ?: 'PDF'));
                    @endphp
                    <a href="{{ route('panduan-sistem.lampian-file-main.show', $file->nama_dokumen) }}"
                       target="_blank"
                       class="group flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/20 px-4 py-3 hover:border-primary/40 hover:bg-accent/40 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="inline-flex items-center justify-center rounded-lg bg-primary/10 text-primary px-2 py-1.5 text-[11px] font-semibold shrink-0">
                                {{ $ext }}
                            </span>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs font-medium text-foreground truncate group-hover:text-primary transition-colors">{{ $file->nama_dokumen }}</span>
                                <span class="text-[11px] text-muted-foreground tabular-nums">{{ $file->ukuran_dokumen_human }}</span>
                            </div>
                        </div>
                        <span class="kt-btn kt-btn-primary kt-btn-xs shrink-0">
                            <i class="ki-filled ki-file-down text-xs"></i>
                            Unduh
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    @else
        <div class="py-10 text-center text-sm text-muted-foreground">
            Memuat detail panduan sistem...
        </div>
    @endif
</div>
