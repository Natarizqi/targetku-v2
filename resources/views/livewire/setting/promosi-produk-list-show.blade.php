@php
    $detectCategory = function (?string $judul): array {
        $lower = strtolower((string) $judul);
        if (str_contains($lower, 'workshop') || str_contains($lower, 'pelatihan') || str_contains($lower, 'training')) {
            return ['label' => 'Workshop & Pelatihan', 'icon' => 'ki-filled ki-teacher'];
        }
        if (str_contains($lower, 'enterprise') || str_contains($lower, 'upgrade') || str_contains($lower, 'paket')) {
            return ['label' => 'Paket Upgrade', 'icon' => 'ki-filled ki-crown-2'];
        }

        return ['label' => 'Pendampingan & Konsultansi', 'icon' => 'ki-filled ki-briefcase'];
    };

    $waNumber = '6281215177755';
@endphp

<div class="flex flex-col gap-6">
    @if($mode === 'list')
        {{-- Search & Count Toolbar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <label class="kt-input w-full sm:max-w-sm">
                <i class="ki-filled ki-magnifier text-muted-foreground"></i>
                <input type="text" wire:model.live.debounce.350ms="search" placeholder="Cari program atau layanan..." />
            </label>
            <div class="flex items-center gap-3 text-xs text-muted-foreground tabular-nums">
                <span>Menampilkan <strong class="font-medium text-foreground">{{ $promosiProduk->total() }}</strong> program penawaran</span>
            </div>
        </div>
    @endif

    @if($promosiProduk->count() > 0)
        {{-- Featured Spotlight Banner (Mode List, Page 1, No Search) --}}
        @if($featured)
            @php
                $featCat = $detectCategory($featured->judul);
                $featWaText = urlencode('Halo Tim Jaya Institute Indonesia, saya tertarik dengan program "' . $featured->judul . '" di TargetKu. Mohon informasi lebih lanjut.');
            @endphp
            <div class="rounded-2xl border border-border bg-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-xs">
                {{-- Visual Editorial Panel --}}
                <div class="lg:col-span-5 relative isolate min-h-[220px] lg:min-h-[280px] bg-[#1E2B4B] dark:bg-[#10182B] overflow-hidden flex flex-col justify-between p-6">
                    @if($featured->nama_thumbnail)
                        <img src="{{ route('promosi-produk.thumbnail.show', $featured->nama_thumbnail) }}"
                             alt="{{ $featured->judul }}"
                             class="absolute inset-0 w-full h-full object-cover" />
                        <div class="absolute inset-0 bg-[#141E36]/45"></div>
                    @else
                        {{-- Subtle architectural grid lines --}}
                        <div class="absolute inset-0 opacity-[0.07]"
                             style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>
                        {{-- Signature Archer Gold vertical accent bar --}}
                        <div class="absolute left-0 top-6 bottom-6 w-1 rounded-r-full bg-[#F5B818]"></div>
                    @endif

                    <div class="relative z-[1] flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-md bg-[#F5B818] text-[#141B2D] px-2.5 py-1 text-xs font-semibold">
                            <i class="ki-filled ki-star text-xs"></i>
                            Program Pilihan
                        </span>
                        <span class="text-xs font-medium text-white/60 tabular-nums">Edisi 01</span>
                    </div>

                    @if(!$featured->nama_thumbnail)
                        <div class="relative z-[1] my-auto py-4 flex items-center gap-4">
                            <div class="size-14 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                                <i class="{{ $featCat['icon'] }} text-2xl text-[#F5B818]"></i>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-[#F5B818] font-medium">{{ $featCat['label'] }}</span>
                                <span class="text-sm font-medium text-white/90 leading-snug">Jaya Institute Indonesia</span>
                            </div>
                        </div>
                    @endif

                    <div class="relative z-[1] flex items-center justify-between text-xs text-white/70 border-t border-white/15 pt-3 tabular-nums">
                        <span>TargetKu Official Program</span>
                        <span>{{ $featured->tanggal_promosi }}</span>
                    </div>
                </div>

                {{-- Editorial Copy & CTA Panel --}}
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-5">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="kt-badge kt-badge-outline kt-badge-sm">{{ $featCat['label'] }}</span>
                            <span class="text-muted-foreground tabular-nums">Dipublikasikan {{ $featured->tanggal_promosi }}</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-foreground leading-snug">
                            {{ $featured->judul }}
                        </h2>
                        <p class="text-sm text-secondary-foreground leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featured->deskripsi ?? ''), 240) }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-border">
                        <button type="button"
                                onclick="detailPromosi({{ $featured->id }})"
                                class="kt-btn kt-btn-primary kt-btn-sm">
                            Pelajari Program
                            <i class="ki-filled ki-arrow-right text-xs"></i>
                        </button>
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $featWaText }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="kt-btn kt-btn-outline kt-btn-sm">
                            <i class="ki-filled ki-whatsapp text-sm text-emerald-600 dark:text-emerald-400"></i>
                            Konsultasi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- Remaining / All Promo Cards --}}
        @php
            $gridItems = $featured ? $promosiProduk->skip(1) : $promosiProduk;
        @endphp

        @if($gridItems->count() > 0)
            <div class="flex flex-col gap-3">
                @if($featured)
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground">Penawaran &amp; Layanan Lainnya</h3>
                        <span class="text-xs text-muted-foreground tabular-nums">{{ $gridItems->count() }} program</span>
                    </div>
                @endif

                <div class="grid grid-cols-1 {{ $mode === 'list' ? 'md:grid-cols-2 lg:grid-cols-3' : 'md:grid-cols-2' }} gap-5">
                    @foreach($gridItems as $item)
                        @php
                            $cat = $detectCategory($item->judul);
                            $edition = str_pad((string) ($featured ? $loop->iteration + 1 : $loop->iteration), 2, '0', STR_PAD_LEFT);
                            $isDarkCover = $loop->iteration % 2 === 1;
                        @endphp
                        <article class="group rounded-xl border border-border bg-card overflow-hidden flex flex-col justify-between transition-colors hover:border-primary/40">
                            <div>
                                {{-- Visual Cover --}}
                                <div class="relative isolate aspect-[16/9] overflow-hidden border-b border-border {{ $isDarkCover ? 'bg-[#283860] dark:bg-[#131E36]' : 'bg-[#1D2B4B] dark:bg-[#17233D]' }}">
                                    @if($item->nama_thumbnail)
                                        <img src="{{ route('promosi-produk.thumbnail.show', $item->nama_thumbnail) }}"
                                             alt="{{ $item->judul }}"
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-[#0E131F]/60 via-transparent to-transparent"></div>
                                    @else
                                        <div class="absolute inset-0 opacity-[0.08]"
                                             style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
                                        <div class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full bg-[#F5B818]"></div>
                                        <div class="relative z-[1] h-full p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between">
                                                <span class="inline-flex items-center gap-1.5 rounded-md bg-white/12 border border-white/15 px-2.5 py-1 text-[11px] font-medium text-white">
                                                    <i class="{{ $cat['icon'] }} text-xs text-[#F5B818]"></i>
                                                    {{ $cat['label'] }}
                                                </span>
                                                <span class="text-xs font-medium text-white/50 tabular-nums">{{ $edition }}</span>
                                            </div>
                                            <div class="flex items-end justify-between gap-2">
                                                <span class="text-xs text-white/75 font-medium">Jaya Institute Indonesia</span>
                                                <span class="text-[11px] text-white/55 tabular-nums">{{ $item->tanggal_promosi }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Card Copy --}}
                                <div class="p-5 flex flex-col gap-2">
                                    @if($item->nama_thumbnail)
                                        <div class="flex items-center justify-between gap-2 text-xs text-muted-foreground tabular-nums">
                                            <span>{{ $cat['label'] }}</span>
                                            <span>{{ $item->tanggal_promosi }}</span>
                                        </div>
                                    @endif
                                    <h4 class="text-base font-semibold text-foreground leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                        {{ $item->judul }}
                                    </h4>
                                    <p class="text-xs text-secondary-foreground leading-relaxed line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 150) }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-5 py-3.5 border-t border-border bg-muted/15 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-muted-foreground">Penawaran resmi</span>
                                <button type="button"
                                        class="kt-btn kt-btn-outline kt-btn-xs group-hover:border-primary group-hover:text-primary"
                                        onclick="detailPromosi({{ $item->id }})">
                                    Lihat Detail
                                    <i class="ki-filled ki-arrow-right text-[11px]"></i>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        @if($mode === 'list')
            <div class="pt-1">{{ $promosiProduk->links() }}</div>
        @endif
    @else
        <x-empty-state icon="ki-filled ki-discount"
                       title="Belum ada promosi produk"
                       description="Materi promosi produk dan penawaran terbaru akan tampil di sini." />
    @endif
</div>
