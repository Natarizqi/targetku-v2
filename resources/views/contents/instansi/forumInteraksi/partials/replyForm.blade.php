<template id="template_reply_komentar">
    <form class="flex flex-col gap-2.5 rounded-lg bg-muted/40 border border-border p-3" data-reply-form novalidate>
        @csrf
        <input type="hidden" name="forumId" value="{{ $forum->id }}" />
        <input type="hidden" name="parentId" value="" data-reply-parent-id />

        <div class="flex items-center justify-between gap-2 text-xs">
            <span class="text-muted-foreground">
                Membalas <strong class="text-foreground font-medium" data-reply-target-name></strong>
            </span>
            <button
                type="button"
                onclick="cancelReply()"
                class="text-muted-foreground hover:text-foreground transition-colors"
                aria-label="Tutup form balasan"
            >
                <i class="ki-filled ki-cross text-xs"></i>
            </button>
        </div>

        <div>
            <textarea
                name="komentar"
                rows="2"
                class="kt-textarea w-full bg-card"
                placeholder="Tulis balasan Anda..."
                data-reply-input
            ></textarea>
        </div>

        <div class="flex items-center justify-end gap-2">
            <button type="button" onclick="cancelReply()" class="kt-btn kt-btn-outline kt-btn-xs">
                Batal
            </button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-xs">
                Kirim Balasan
            </button>
        </div>
    </form>
</template>
