<div>
    @if(!empty($dataManajemen) && $dataManajemen->isNotEmpty())
        <div class="text-xs font-medium text-foreground mb-2">
            Berhasil mengimpor {{ $dataManajemen->count() }} akun manajemen baru:
        </div>
        <div class="kt-scrollable-x-auto border border-border rounded-lg">
            <table class="kt-table text-xs w-full">
                <thead>
                    <tr class="bg-muted/30 border-b border-border">
                        <th class="py-2 px-3 text-left">No. Reg / Username</th>
                        <th class="py-2 px-3 text-left">Nama Lengkap</th>
                        <th class="py-2 px-3 text-left">Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($dataManajemen as $item)
                        <tr>
                            <td class="py-2 px-3 tabular-nums">{{ $item->noreg }}</td>
                            <td class="py-2 px-3">{{ $item->nama_lengkap }}</td>
                            <td class="py-2 px-3">{{ $item->user->email ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-xs text-muted-foreground">Hasil impor akun baru akan muncul di sini setelah proses selesai.</p>
    @endif
</div>
