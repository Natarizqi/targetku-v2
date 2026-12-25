<div>
    @if(!empty($anggota) && $anggota->isNotEmpty())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($anggota as $a)
                <div class="kt-card p-4 flex flex-col gap-1.5">
                    <div class="text-sm font-medium text-mono">{{ $a->nama_anggota }}</div>
                    <div class="text-xs text-muted-foreground tabular-nums">
                        {{ $a->selesai ?? 0 }}/{{ $a->totalPekerjaan ?? 0 }} pekerjaan selesai
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $anggota->links() }}</div>
    @else
        <x-card><x-empty-state icon="ki-filled ki-users" title="Belum ada anggota pekerjaan" /></x-card>
    @endif
</div>
