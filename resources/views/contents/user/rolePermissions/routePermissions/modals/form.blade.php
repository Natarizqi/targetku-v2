<x-modal id="modal_route_permission" title="Tambah Route Permission" size="max-w-[520px]">
    <form id="form_route_permission" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="route_perm_id" value="" />

        @if(count($unregisteredRoutes) > 0)
            <div id="unregistered_route_picker_wrap" class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="unregisteredRoutePicker">
                    Pilih Cepat Route Belum Terdaftar ({{ count($unregisteredRoutes) }})
                </label>
                <select id="unregisteredRoutePicker" class="kt-select">
                    <option value="">-- Pilih route aplikasi (atau ketik manual di bawah) --</option>
                    @foreach($unregisteredRoutes as $routeItem)
                        <option value="{{ $routeItem['name'] }}"
                                data-uri="{{ $routeItem['uri'] }}"
                                data-method="{{ $routeItem['method'] }}">
                            {{ $routeItem['name'] }} [{{ $routeItem['method'] }} {{ $routeItem['uri'] }}]
                        </option>
                    @endforeach
                </select>
                <span class="text-2xs text-secondary-foreground">Memilih route di atas otomatis mengisi Nama Route &amp; saran Keterangan agar bebas typo.</span>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="permissionRoute">Nama Route</label>
            <input type="text" id="permissionRoute" name="permissionRoute" class="kt-input font-mono text-xs" placeholder="Contoh: data-kpi.index" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="keterangan">Keterangan</label>
            <input type="text" id="keterangan" name="keterangan" class="kt-input" placeholder="Deskripsi singkat fungsi route" required />
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
        </div>
    </form>
</x-modal>
