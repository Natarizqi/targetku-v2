@php
    $detectModule = function (string $title): array {
        $lower = strtolower($title);
        if (str_contains($lower, 'setup') || str_contains($lower, 'instansi') || str_contains($lower, 'akun')) {
            return ['label' => 'Mulai Cepat', 'icon' => 'ki-filled ki-rocket'];
        }
        if (str_contains($lower, 'kpi') || str_contains($lower, 'kinerja') || str_contains($lower, 'program')) {
            return ['label' => 'KPI & Program Kerja', 'icon' => 'ki-filled ki-chart-line-up'];
        }
        if (str_contains($lower, 'monitoring') || str_contains($lower, 'laporan') || str_contains($lower, 'validasi')) {
            return ['label' => 'Monitoring & Laporan', 'icon' => 'ki-filled ki-document'];
        }
        return ['label' => 'Panduan Platform', 'icon' => 'ki-filled ki-book-open'];
    };
@endphp

<div class="flex flex-col gap-6">
    @if($mode === 'list')
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <label class="kt-input w-full sm:max-w-sm">
                <i class="ki-filled ki-magnifier"></i>
                <input type="text" wire:model.live.debounce.350ms="search" placeholder="Cari topik panduan..." />
            </label>
            <span class="text-xs text-muted-foreground tabular-nums">
                Menampilkan <strong class="text-foreground font-semibold">{{ $panduanSistem->total() }}</strong> modul panduan
            </span>
        </div>
    @endif

    @if($panduanSistem->count() > 0)
        <div class="grid grid-cols-1 {{ $mode === 'list' ? 'md:grid-cols-2 lg:grid-cols-3' : 'md:grid-cols-3' }} gap-5">
            @foreach($panduanSistem as $item)
                @php
                    $mod = $detectModule((string) $item->judul);
                    $chapter = str_pad((string) (($panduanSistem->currentPage() - 1) * $panduanSistem->perPage() + $loop->iteration), 2, '0', STR_PAD_LEFT);
                    $firstFile = $item->lampiranFile?->first();
                    $fileCount = (int) ($item->lampiran_file_count ?? $item->lampiranFile?->count() ?? 0);
                    $ext = strtoupper((string) ($firstFile?->type_dokumen ?: pathinfo((string) ($firstFile?->nama_dokumen ?? ''), PATHINFO_EXTENSION) ?: 'PDF'));
                @endphp
                <article class="group rounded-xl border border-border bg-card overflow-hidden flex flex-col justify-between transition-colors hover:border-primary/40">
                    <div>
                        {{-- Chapter Header Strip --}}
                        <div class="relative isolate aspect-[16/9] overflow-hidden border-b border-border bg-[#F4F6FA] dark:bg-[#131D33]">
                            @if($item->nama_thumbnail)
                                <img src="{{ route('panduan-sistem.thumbnail.show', $item->nama_thumbnail) }}"
                                     alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover" />
                            @else
                                <div class="h-full p-5 flex flex-col justify-between relative">
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#283860] dark:bg-[#F5B818]"></div>
                                    <div class="flex items-center justify-between gap-2 ps-2">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-secondary-foreground">
                                            <i class="{{ $mod['icon'] }} text-sm text-primary"></i>
                                            {{ $mod['label'] }}
                                        </span>
                                        <span class="text-xs font-semibold text-muted-foreground tabular-nums">Bab {{ $chapter }}</span>
                                    </div>
                                    <div class="ps-2 flex items-end justify-between gap-2">
                                        @if($firstFile)
                                            <div class="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs tabular-nums">
                                                <span class="font-semibold text-primary">{{ $ext }}</span>
                                                @if($firstFile->ukuran_dokumen)
                                                    <span class="text-border">|</span>
                                                    <span class="text-muted-foreground">{{ $firstFile->ukuran_dokumen_human }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-muted-foreground">Artikel panduan</span>
                                        @endif
                                        <span class="text-[11px] text-muted-foreground tabular-nums">{{ $item->tanggal_bonus }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex flex-col gap-2">
                            <h3 class="text-base font-semibold text-foreground leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-xs text-secondary-foreground leading-relaxed line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 150) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-border flex items-center justify-between gap-2 bg-muted/15">
                        <span class="inline-flex items-center gap-1.5 text-xs text-muted-foreground tabular-nums">
                            <i class="ki-filled ki-document text-xs"></i>
                            {{ $fileCount > 0 ? $fileCount . ' berkas PDF' : 'Panduan teks' }}
                        </span>
                        <div class="flex items-center gap-1.5">
                            @if($firstFile)
                                <a href="{{ route('panduan-sistem.lampian-file-main.show', $firstFile->nama_dokumen) }}"
                                   target="_blank"
                                   class="kt-btn kt-btn-outline kt-btn-xs">
                                    <i class="ki-filled ki-file-down text-xs"></i>
                                    Unduh
                                </a>
                            @endif
                            <button type="button"
                                    onclick="detailPanduan({{ $item->id }})"
                                    class="kt-btn kt-btn-primary kt-btn-xs">
                                Baca
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($mode === 'list' && $panduanSistem->hasPages())
            <div class="pt-2">{{ $panduanSistem->links() }}</div>
        @endif
    @else
        <x-empty-state icon="ki-filled ki-book-open"
                       title="Panduan tidak ditemukan"
                       description="Coba kata kunci lain atau periksa kembali daftar dokumentasi sistem." />
    @endif
</div>
