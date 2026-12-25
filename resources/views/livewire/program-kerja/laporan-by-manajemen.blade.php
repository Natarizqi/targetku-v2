<div class="flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <label class="kt-input w-full sm:max-w-xs">
            <i class="ki-filled ki-magnifier"></i>
            <input type="text"
                   wire:model.live.debounce.350ms="search"
                   placeholder="Cari nama manajemen / SDM..." />
        </label>
        <span class="text-xs text-muted-foreground tabular-nums">
            Total {{ $dataManajemen->total() }} personel
        </span>
    </div>

    @if($dataManajemen->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($dataManajemen as $item)
                @php
                    $prokerPct = ($item->totalLeaderProgramKerja ?? 0) > 0
                        ? round(($item->programKerjaSelesai / $item->totalLeaderProgramKerja) * 100, 1)
                        : 0;
                    $pekerjaanPct = ($item->totalPekerjaan ?? 0) > 0
                        ? round(($item->totalPekerjaanSelesai / $item->totalPekerjaan) * 100, 1)
                        : 0;
                    $initials = collect(explode(' ', trim($item->nama_lengkap ?? 'U')))
                        ->filter()->take(2)
                        ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
                        ->implode('');
                @endphp
                <div class="kt-card p-5 flex flex-col gap-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="size-10 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-semibold shrink-0">
                                {{ $initials ?: 'U' }}
                            </span>
                            <div class="min-w-0">
                                <div class="font-semibold text-foreground truncate">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs text-muted-foreground truncate">
                                    {{ $item->jabatan ?: 'Manajemen' }}
                                    @if($item->noreg)
                                        &middot; {{ $item->noreg }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary shrink-0 tabular-nums">
                            {{ $item->totalAnggotaProgramKerja ?? 0 }} Proker
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-border">
                        {{-- Program Kerja --}}
                        <div class="flex flex-col gap-2 tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-foreground">Program Kerja (Leader)</span>
                                <span class="font-semibold text-primary">{{ $prokerPct }}%</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
                                <div class="h-full rounded-full bg-primary" style="width: {{ min(100, $prokerPct) }}%"></div>
                            </div>
                            <div class="grid grid-cols-3 gap-1.5 text-[11px] text-muted-foreground pt-1">
                                <div>Total: <strong class="text-foreground">{{ $item->totalLeaderProgramKerja ?? 0 }}</strong></div>
                                <div>Selesai: <strong class="text-foreground">{{ $item->programKerjaSelesai ?? 0 }}</strong></div>
                                <div>Berjalan: <strong class="text-foreground">{{ $item->programKerjaBerjalan ?? 0 }}</strong></div>
                                <div>Pending: <strong class="text-foreground">{{ $item->programKerjaPending ?? 0 }}</strong></div>
                                <div>Terlambat: <strong class="{{ ($item->programKerjaTerlambat ?? 0) > 0 ? 'text-destructive' : 'text-foreground' }}">{{ $item->programKerjaTerlambat ?? 0 }}</strong></div>
                                <div>Nonaktif: <strong class="text-foreground">{{ $item->programKerjaTidakAktif ?? 0 }}</strong></div>
                            </div>
                        </div>

                        {{-- Pekerjaan --}}
                        <div class="flex flex-col gap-2 tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-foreground">Pekerjaan</span>
                                <span class="font-semibold text-primary">{{ $pekerjaanPct }}%</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
                                <div class="h-full rounded-full bg-primary" style="width: {{ min(100, $pekerjaanPct) }}%"></div>
                            </div>
                            <div class="grid grid-cols-3 gap-1.5 text-[11px] text-muted-foreground pt-1">
                                <div>Total: <strong class="text-foreground">{{ $item->totalPekerjaan ?? 0 }}</strong></div>
                                <div>Selesai: <strong class="text-foreground">{{ $item->totalPekerjaanSelesai ?? 0 }}</strong></div>
                                <div>Proses: <strong class="text-foreground">{{ $item->totalPekerjaanDikerjakan ?? 0 }}</strong></div>
                                <div>Tunggu: <strong class="text-foreground">{{ $item->totalPekerjaanDaftartunggu ?? 0 }}</strong></div>
                                <div>Ditunda: <strong class="text-foreground">{{ $item->totalPekerjaanDitunda ?? 0 }}</strong></div>
                                <div>Terlambat: <strong class="{{ ($item->totalPekerjaanTerlambat ?? 0) > 0 ? 'text-destructive' : 'text-foreground' }}">{{ $item->totalPekerjaanTerlambat ?? 0 }}</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $dataManajemen->links() }}
        </div>
    @else
        <x-empty-state icon="ki-filled ki-people"
                       title="Belum ada data monev aktifitas"
                       description="Tidak ditemukan data manajemen pada periode atau kata kunci yang dipilih." />
    @endif
</div>
