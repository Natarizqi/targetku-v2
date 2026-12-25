<div>
    @if($forum->isNotEmpty())
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($forum as $item)
                <div class="kt-card p-5 flex flex-col justify-between gap-4">
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('forum-interaksi.join-forum', $item->id) }}" class="text-base font-medium text-mono hover:text-primary transition-colors">
                            {{ $item->judul }}
                        </a>
                        <p class="text-xs text-secondary-foreground leading-relaxed">
                            {{ $item->ringkasan_isi }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-border text-xs text-muted-foreground">
                        <span class="tabular-nums">{{ $item->waktu_create }} · {{ $item->komentar_count ?? 0 }} komentar</span>
                        <a href="{{ route('forum-interaksi.join-forum', $item->id) }}" class="text-primary font-medium hover:underline">
                            Buka
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $forum->links() }}
        </div>
    @else
        <x-card>
            <x-empty-state icon="ki-filled ki-messages" title="Belum ada bahasan forum" description="Mulai diskusi baru melalui halaman Kelola Bahasan Saya." />
        </x-card>
    @endif
</div>
