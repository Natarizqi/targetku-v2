<div class="inline-flex items-center justify-end gap-1.5">
    <button type="button" class="kt-btn kt-btn-icon kt-btn-sm kt-btn-ghost" title="Pratinjau" onclick="showTerm({{ $term->id }})">
        <i class="ki-filled ki-eye text-sm"></i>
    </button>
    <button type="button" class="kt-btn kt-btn-icon kt-btn-sm kt-btn-ghost" title="Edit" onclick="editTerm({{ $term->id }})">
        <i class="ki-filled ki-pencil text-sm"></i>
    </button>
    <button type="button" class="kt-btn kt-btn-icon kt-btn-sm kt-btn-ghost text-destructive" title="Hapus" onclick="hapusTerm({{ $term->id }})">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
