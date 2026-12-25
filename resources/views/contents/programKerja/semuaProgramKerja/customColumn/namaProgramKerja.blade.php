<div class="flex flex-col">
    <a href="{{ route('program-kerja.lihat.index', $programKerja->id) }}" class="font-medium text-foreground hover:text-primary transition-colors">
        {{ $programKerja->nama_program_kerja }}
    </a>
    @if($programKerja->status_terlambat)
        <div class="mt-1">{!! $programKerja->status_terlambat !!}</div>
    @endif
</div>
