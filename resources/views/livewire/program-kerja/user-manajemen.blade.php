<div>
    @if(!empty($userProgramKerja) && $userProgramKerja->isNotEmpty())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($userProgramKerja as $u)
                <div class="kt-card p-4 flex flex-col gap-2">
                    <div class="text-sm font-medium text-mono">{{ $u->nama_lengkap }}</div>
                    <div class="text-xs text-muted-foreground tabular-nums">
                        {{ $u->selesai ?? 0 }}/{{ $u->totalPekerjaan ?? 0 }} pekerjaan selesai · {{ $u->terlambat ?? 0 }} terlambat
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $userProgramKerja->links() }}</div>
    @else
        <x-card><x-empty-state icon="ki-filled ki-users" title="Belum ada anggota manajemen" /></x-card>
    @endif
</div>
