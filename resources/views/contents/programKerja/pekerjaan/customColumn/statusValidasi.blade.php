<div class="flex flex-wrap items-center gap-1.5">
    @include('contents.programKerja.pekerjaan.customColumn.statusPekerjaan', ['pekerjaan' => $pekerjaan])

    @if($pekerjaan->status_validasi === 'Y' || $pekerjaan->status_pekerjaan === 'done')
        @include('contents.programKerja.pekerjaan.customColumn.validasi', ['pekerjaan' => $pekerjaan])
    @endif
</div>
