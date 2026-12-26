@php
    $detectBonusMeta = function ($item): array {
        $firstFile = $item->lampiranFile?->first();
        $ext = strtoupper((string) ($firstFile?->type_dokumen ?: pathinfo((string) ($firstFile?->nama_dokumen ?? ''), PATHINFO_EXTENSION) ?: 'PDF'));
        $size = $firstFile?->ukuran_dokumen ? $firstFile->ukuran_dokumen_human : null;
        $count = (int) ($item->lampiran_file_count ?? $item->lampiranFile?->count() ?? 0);

        $lower = strtolower((string) $item->judul);
        if (str_contains($lower, 'template') || str_contains($lower, 'excel')) {
            $kind = ['label' => 'Template Kerja', 'icon' => 'ki-filled ki-document'];
        } elseif (str_contains($lower, 'e-book') || str_contains($lower, 'ebook') || str_contains($lower, 'panduan')) {
            $kind = ['label' => 'E-Book & Panduan', 'icon' => 'ki-filled ki-book-open'];
        } else {
            $kind = ['label' => 'Checklist & Toolkit', 'icon' => 'ki-filled ki-questionnaire-tablet'];
        }

        return [
            'ext' => $ext,
            'size' => $size,
            'count' => $count,
            'firstFile' => $firstFile,
            'label' => $kind['label'],
            'icon' => $kind['icon'],
        ];
    };
@endphp

<div class="flex flex-col gap-6">
    @if($mode === 'list')
        {{-- Filter Pills + Search Toolbar --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button"
                        wire:click="setFilter('semua')"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors {{ $filter === 'semua' ? 'bg-primary text-primary-foreground' : 'border border-border bg-card text-secondary-foreground hover:bg-accent hover:text-foreground' }}">
                    <span>Semua Materi</span>
                    <span class="tabular-nums opacity-80">({{ $totalSemua }})</span>
                </button>
                <button type="button"
                        wire:click="setFilter('unggulan')"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors {{ $filter === 'unggulan' ? 'bg-primary text-primary-foreground' : 'border border-border bg-card text-secondary-foreground hover:bg-accent hover:text-foreground' }}">
                    <i class="ki-filled ki-star text-xs {{ $filter === 'unggulan' ? '' : 'text-[#D99D08]' }}"></i>
                    <span>Pilihan Unggulan</span>
                    <span class="tabular-nums opacity-80">({{ $totalUnggulan }})</span>
                </button>
            </div>

            <label class="kt-input w-full md:max-w-xs">
                <i class="ki-filled ki-magnifier text-muted-foreground"></i>
                <input type="text" wire:model.live.debounce.350ms="search" placeholder="Cari template atau e-book..." />
            </label>
        </div>
    @endif

    @if($premiumBonus->count() > 0)
        {{-- Featured Bonus Spotlight --}}
        @if($featured)
            @php $fMeta = $detectBonusMeta($featured); @endphp
            <div class="rounded-2xl border border-border bg-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-xs">
                {{-- Tactile Document / Book Cover Showcase --}}
                <div class="lg:col-span-5 relative isolate min-h-[230px] lg:min-h-[280px] bg-[#16223B] dark:bg-[#0F172A] p-6 flex items-center justify-center overflow-hidden">
                    @if($featured->nama_thumbnail)
                        <img src="{{ route('premium-bonus.thumbnail.show', $featured->nama_thumbnail) }}"
                             alt="{{ $featured->judul }}"
                             class="absolute inset-0 w-full h-full object-cover" />
                        <div class="absolute inset-0 bg-[#10182B]/40"></div>
                    @else
                        <div class="absolute inset-0 opacity-[0.07]"
                             style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 26px 26px;"></div>

                        {{-- Rendered miniature editorial workbook / e-book cover --}}
                        <div class="relative z-[1] w-full max-w-[260px] rounded-xl bg-[#283860] border border-white/15 shadow-lg overflow-hidden">
                            <div class="h-1.5 w-full bg-[#F5B818]"></div>
                            <div class="p-4 flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded bg-[#F5B818]/20 text-[#F5B818] px-2 py-0.5 text-[10px] font-semibold tracking-wide">
                                        {{ $fMeta['ext'] }}
                                    </span>
                                    <span class="text-[11px] text-white/60 tabular-nums">{{ $fMeta['size'] ?? 'Siap unduh' }}</span>
                                </div>
                                <div class="text-sm font-semibold text-white leading-snug line-clamp-3">
                                    {{ $featured->judul }}
                                </div>
                                <div class="pt-3 mt-1 border-t border-white/15 flex items-center justify-between text-[11px] text-white/70">
                                    <span>TargetKu Bonus</span>
                                    <span class="tabular-nums">{{ $fMeta['count'] }} file</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Spotlight Copy & Actions --}}
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-5">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1 rounded-md bg-[#FEF9E7] dark:bg-[#F5B818]/15 text-[#A67400] dark:text-[#F5B818] px-2.5 py-1 font-semibold">
                                <i class="ki-filled ki-star text-xs"></i>
                                Bonus Unggulan
                            </span>
                            <span class="kt-badge kt-badge-outline kt-badge-sm">{{ $fMeta['label'] }}</span>
                            @if($fMeta['count'] > 0)
                                <span class="text-muted-foreground tabular-nums">{{ $fMeta['count'] }} lampiran ({{ $fMeta['ext'] }}{{ $fMeta['size'] ? ' · ' . $fMeta['size'] : '' }})</span>
                            @endif
                        </div>

                        <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-foreground leading-snug">
                            {{ $featured->judul }}
                        </h2>

                        <p class="text-sm text-secondary-foreground leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featured->deskripsi ?? ''), 240) }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-border">
                        @if($fMeta['firstFile'])
                            <a href="{{ route('premium-bonus.lampian-file-main.show', $fMeta['firstFile']->nama_dokumen) }}"
                               target="_blank"
                               class="kt-btn kt-btn-primary kt-btn-sm">
                                <i class="ki-filled ki-file-down text-sm"></i>
                                Unduh Materi
                            </a>
                        @endif
                        <button type="button"
                                onclick="detailBonus({{ $featured->id }})"
                                class="kt-btn {{ $fMeta['firstFile'] ? 'kt-btn-outline' : 'kt-btn-primary' }} kt-btn-sm">
                            Lihat Detail &amp; Lampiran
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @php
            $gridItems = $featured ? $premiumBonus->reject(fn ($b) => $b->id === $featured->id) : $premiumBonus;
        @endphp

        @if($gridItems->count() > 0)
            <div class="flex flex-col gap-3">
                @if($featured)
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">Koleksi Materi Bonus Lainnya</h3>
                        <span class="text-xs text-muted-foreground tabular-nums">{{ $gridItems->count() }} materi</span>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($gridItems as $item)
                        @php $meta = $detectBonusMeta($item); @endphp
                        <article class="group rounded-xl border border-border bg-card overflow-hidden flex flex-col justify-between transition-colors hover:border-primary/40">
                            <div>
                                {{-- Visual Cover --}}
                                <div class="relative isolate aspect-[16/9] overflow-hidden border-b border-border bg-[#F4F6FA] dark:bg-[#131D33]">
                                    @if($item->nama_thumbnail)
                                        <img src="{{ route('premium-bonus.thumbnail.show', $item->nama_thumbnail) }}"
                                             alt="{{ $item->judul }}"
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                                    @else
                                        <div class="h-full p-5 flex flex-col justify-between relative">
                                            {{-- Accent spine --}}
                                            <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $item->unggulan === 'ya' ? 'bg-[#F5B818]' : 'bg-[#283860] dark:bg-[#3A4F84]' }}"></div>
                                            <div class="flex items-center justify-between gap-2 ps-2">
                                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-secondary-foreground">
                                                    <i class="{{ $meta['icon'] }} text-sm text-primary"></i>
                                                    {{ $meta['label'] }}
                                                </span>
                                                @if($item->unggulan === 'ya')
                                                    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">Unggulan</span>
                                                @endif
                                            </div>
                                            <div class="ps-2 flex items-end justify-between gap-2">
                                                <div class="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs tabular-nums">
                                                    <span class="font-semibold text-primary">{{ $meta['ext'] }}</span>
                                                    @if($meta['size'])
                                                        <span class="text-border">|</span>
                                                        <span class="text-muted-foreground">{{ $meta['size'] }}</span>
                                                    @endif
                                                </div>
                                                <span class="text-[11px] text-muted-foreground tabular-nums">{{ $item->tanggal_bonus }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Card Content --}}
                                <div class="p-5 flex flex-col gap-2">
                                    <h4 class="text-base font-semibold text-foreground leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                        {{ $item->judul }}
                                    </h4>
                                    <p class="text-xs text-secondary-foreground leading-relaxed line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 150) }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-5 py-3.5 border-t border-border bg-muted/15 flex items-center justify-between gap-2">
                                <span class="text-xs text-muted-foreground tabular-nums">
                                    <i class="ki-filled ki-document text-xs mr-0.5"></i>
                                    {{ $meta['count'] }} lampiran
                                </span>
                                <div class="flex items-center gap-1.5">
                                    @if($meta['firstFile'])
                                        <a href="{{ route('premium-bonus.lampian-file-main.show', $meta['firstFile']->nama_dokumen) }}"
                                           target="_blank"
                                           class="kt-btn kt-btn-outline kt-btn-xs"
                                           title="Unduh langsung">
                                            <i class="ki-filled ki-file-down text-xs"></i>
                                            Unduh
                                        </a>
                                    @endif
                                    <button type="button"
                                            class="kt-btn kt-btn-primary kt-btn-xs"
                                            onclick="detailBonus({{ $item->id }})">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        @if($mode === 'list')
            <div class="pt-1">{{ $premiumBonus->links() }}</div>
        @endif
    @else
        <x-empty-state icon="ki-filled ki-gift"
                       title="Belum ada premium bonus"
                       description="Materi bonus eksklusif sesuai filter pencarian belum tersedia." />
    @endif
</div>
