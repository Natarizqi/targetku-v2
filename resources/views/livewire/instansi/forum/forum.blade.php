<div>
    @if($forum->isNotEmpty())
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($forum as $item)
                @php
                    $authorName = $item->penulis?->name ?? 'Pengguna';
                    $initials = collect(explode(' ', trim($authorName)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
                        ->implode('');
                @endphp
                <article class="group rounded-xl border border-border bg-card p-5 flex flex-col justify-between gap-4 transition-colors hover:border-primary/40">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="size-7 rounded-full bg-primary/10 text-primary text-[11px] font-semibold flex items-center justify-center shrink-0">
                                    {{ $initials ?: 'U' }}
                                </span>
                                <span class="font-medium text-foreground truncate">{{ $authorName }}</span>
                            </div>
                            <span class="text-[11px] text-muted-foreground tabular-nums shrink-0">{{ $item->waktu_create }}</span>
                        </div>

                        <a href="{{ route('forum-interaksi.join-forum', $item->id) }}"
                           class="text-base font-semibold text-foreground leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                            {{ $item->judul }}
                        </a>

                        <p class="text-xs text-secondary-foreground leading-relaxed line-clamp-3">
                            {{ $item->ringkasan_isi }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-border text-xs">
                        <span class="inline-flex items-center gap-1.5 text-muted-foreground tabular-nums">
                            <i class="ki-filled ki-messages text-xs"></i>
                            {{ $item->komentar_count ?? 0 }} komentar
                        </span>
                        <a href="{{ route('forum-interaksi.join-forum', $item->id) }}"
                           class="inline-flex items-center gap-1 text-primary font-medium hover:underline">
                            Buka Diskusi
                            <i class="ki-filled ki-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($forum->hasPages())
            <div class="mt-6">
                {{ $forum->links() }}
            </div>
        @endif
    @else
        <x-card>
            <x-empty-state icon="ki-filled ki-messages" title="Belum ada bahasan forum" description="Mulai diskusi baru melalui halaman Kelola Bahasan Saya." />
        </x-card>
    @endif
</div>
