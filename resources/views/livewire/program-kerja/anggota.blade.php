<div class="flex flex-col gap-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="kt-input kt-input-sm w-full sm:w-[280px]">
            <i class="ki-filled ki-magnifier text-muted-foreground"></i>
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari nama anggota..."
                   autocomplete="off" />
        </div>

        <a href="{{ route('program-kerja.pekerjaan.index', $programKerjaId) }}" class="kt-btn kt-btn-outline kt-btn-sm">
            <i class="ki-filled ki-user-edit text-xs"></i>
            Kelola di Daftar Pekerjaan
        </a>
    </div>

    @if(!empty($anggota) && $anggota->isNotEmpty())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($anggota as $a)
                @php
                    $total = (int) ($a->totalPekerjaan ?? 0);
                    $selesai = (int) ($a->selesai ?? 0);
                    $berjalan = (int) ($a->berjalan ?? 0);
                    $terlambat = (int) ($a->terlambat ?? 0);
                    $pct = $total > 0 ? round(($selesai / $total) * 100) : 0;
                    $parts = preg_split('/\s+/', trim($a->nama_anggota));
                    $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
                @endphp
                <div class="kt-card p-4 flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <div class="size-10 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-mono truncate">{{ $a->nama_anggota }}</div>
                            <div class="text-xs text-muted-foreground tabular-nums">{{ $total }} pekerjaan ditugaskan</div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-muted-foreground">Progres Penyelesaian</span>
                            <span class="font-medium text-foreground tabular-nums">{{ $pct }}%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-muted overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] tabular-nums">
                        <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-success">{{ $selesai }} Selesai</span>
                        <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary">{{ $berjalan }} Berjalan</span>
                        @if($terlambat > 0)
                            <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-destructive">{{ $terlambat }} Terlambat</span>
                        @endif
                    </div>

                    @if($a->pekerjaan && $a->pekerjaan->isNotEmpty())
                        <div class="pt-2 border-t border-border/60 flex flex-col gap-1">
                            <div class="text-[11px] font-medium text-muted-foreground">Pekerjaan Terkait</div>
                            <ul class="flex flex-col gap-1">
                                @foreach($a->pekerjaan->take(3) as $pk)
                                    <li class="text-xs text-secondary-foreground truncate flex items-center gap-1.5">
                                        <span class="size-1.5 rounded-full shrink-0 {{ $pk->status_pekerjaan === 'done' ? 'bg-emerald-500' : ($pk->status_pekerjaan === 'doing' ? 'bg-blue-500' : 'bg-slate-400') }}"></span>
                                        <span class="truncate" title="{{ $pk->judul }}">{{ $pk->judul }}</span>
                                    </li>
                                @endforeach
                                @if($a->pekerjaan->count() > 3)
                                    <li class="text-[11px] text-primary">+{{ $a->pekerjaan->count() - 3 }} pekerjaan lainnya</li>
                                @endif
                            </ul>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="mt-2">{{ $anggota->links() }}</div>
    @else
        <x-card>
            <x-empty-state icon="ki-filled ki-users"
                           title="Belum ada anggota pekerjaan"
                           description="Tambahkan anggota melalui tombol Kelola Anggota pada masing-masing pekerjaan di tab Pekerjaan." />
        </x-card>
    @endif
</div>
