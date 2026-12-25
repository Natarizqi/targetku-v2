<div>
    @if(!empty($dokumenPendukung) && $dokumenPendukung->isNotEmpty())
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($dokumenPendukung as $doc)
                <div class="kt-card p-4 flex flex-col justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="size-9 rounded-lg bg-muted flex items-center justify-center text-muted-foreground shrink-0">
                            <i class="ki-filled ki-document text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-foreground truncate" title="{{ $doc->nama_dokumen }}">{{ $doc->nama_dokumen }}</div>
                            <div class="text-xs text-muted-foreground mt-0.5 tabular-nums">{{ strtoupper($doc->type_dokumen ?? 'FILE') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-border text-xs">
                        <span class="text-muted-foreground truncate">{{ $doc->pekerjaan->judul ?? '-' }}</span>
                        <a href="{{ route('program-kerja.dokumen.show', [$programKerjaId, $doc->id]) }}" class="kt-link shrink-0 font-medium">Unduh</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-5">{{ $dokumenPendukung->links() }}</div>
    @else
        <x-card>
            <x-empty-state icon="ki-filled ki-document" title="Belum ada dokumen pendukung" description="Dokumen yang diunggah melalui menu Pekerjaan akan terkumpul di sini." />
        </x-card>
    @endif
</div>
