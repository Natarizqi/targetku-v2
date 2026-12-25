@props(['icon' => null])

@php
    $raw = trim((string) $icon);

    $resolved = 'ki-filled ki-element-11';
    if ($raw !== '') {
        if (str_contains($raw, 'ki-')) {
            $resolved = $raw;
        } else {
            $lower = strtolower($raw);
            $resolved = match (true) {
                str_contains($lower, 'user'), str_contains($lower, 'people'), str_contains($lower, 'manajemen') => 'ki-filled ki-users',
                str_contains($lower, 'shield'), str_contains($lower, 'lock'), str_contains($lower, 'role'), str_contains($lower, 'key') => 'ki-filled ki-shield-tick',
                str_contains($lower, 'chart'), str_contains($lower, 'kpi'), str_contains($lower, 'graph') => 'ki-filled ki-chart-line-up',
                str_contains($lower, 'briefcase'), str_contains($lower, 'project'), str_contains($lower, 'task'), str_contains($lower, 'check') => 'ki-filled ki-briefcase',
                str_contains($lower, 'file'), str_contains($lower, 'doc'), str_contains($lower, 'folder') => 'ki-filled ki-document',
                str_contains($lower, 'chat'), str_contains($lower, 'comment'), str_contains($lower, 'forum') => 'ki-filled ki-messages',
                str_contains($lower, 'cog'), str_contains($lower, 'setting'), str_contains($lower, 'gear') => 'ki-filled ki-setting-2',
                str_contains($lower, 'building'), str_contains($lower, 'bank'), str_contains($lower, 'instansi') => 'ki-filled ki-bank',
                str_contains($lower, 'book'), str_contains($lower, 'guide'), str_contains($lower, 'panduan') => 'ki-filled ki-book-open',
                str_contains($lower, 'gift'), str_contains($lower, 'star'), str_contains($lower, 'bonus') => 'ki-filled ki-award',
                str_contains($lower, 'tag'), str_contains($lower, 'promo') => 'ki-filled ki-discount',
                str_contains($lower, 'report'), str_contains($lower, 'print') => 'ki-filled ki-printer',
                default => 'ki-filled ki-abstract-26',
            };
        }
    }
@endphp

<i class="{{ $resolved }} text-lg"></i>
