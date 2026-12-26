@php
    $words = preg_split('/\s+/', trim((string) $authUser->name));
    $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? '', 0, 1));
    $rolesList = $authUser->roles?->pluck('name')->implode(', ') ?: 'Administrator';
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-4">
        <x-card title="Ringkasan Akun" subtitle="Identitas login sistem Anda">
            <div class="flex flex-col items-center text-center gap-3 py-2">
                <div class="size-16 rounded-full bg-accent text-primary font-semibold text-lg flex items-center justify-center border border-border">
                    {{ $initials }}
                </div>
                <div>
                    <div class="text-base font-semibold text-foreground">{{ $authUser->name }}</div>
                    <div class="text-xs text-muted-foreground mt-0.5">{{ $authUser->email }}</div>
                </div>
                <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">{{ $rolesList }}</span>
            </div>

            <div class="mt-4 pt-4 border-t border-border flex flex-col gap-2 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-muted-foreground">Username</span>
                    <span class="font-medium text-foreground tabular-nums">{{ $authUser->username }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-muted-foreground">Status Akun</span>
                    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Aktif</span>
                </div>
            </div>
        </x-card>
    </div>

    <div class="lg:col-span-8">
        <x-card title="Informasi Akun Administrator" subtitle="Perbarui nama tampilan dan alamat email akun Anda">
            <form id="form_setting_profil" class="flex flex-col gap-4" novalidate>
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="admin_name">Nama Lengkap</label>
                        <input type="text" id="admin_name" name="name" class="kt-input" value="{{ $authUser->name }}" required />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="admin_username">Username</label>
                        <input type="text" id="admin_username" class="kt-input bg-muted/40" value="{{ $authUser->username }}" disabled />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="admin_email">Email</label>
                    <input type="email" id="admin_email" name="email" class="kt-input" value="{{ $authUser->email }}" required />
                </div>

                <div class="flex justify-end pt-3 border-t border-border">
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </x-card>
    </div>
</div>
