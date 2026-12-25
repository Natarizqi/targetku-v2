<div class="flex flex-col gap-0.5 min-w-[200px]">
    <a href="{{ route('program-kerja.lihat.index', $itemAktifitas->id) }}"
       class="font-medium text-foreground hover:text-primary transition-colors">
        {{ $itemAktifitas->nama_program_kerja }}
    </a>
    <div class="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
        <span>{{ $itemAktifitas->instansi?->nama_instansi ?? '-' }}</span>
        @if($itemAktifitas->leader)
            <span>&middot;</span>
            <span>{{ $itemAktifitas->leader->nama_lengkap }}</span>
        @endif
        {!! $itemAktifitas->status_pengerjaan_human !!}
    </div>
</div>
