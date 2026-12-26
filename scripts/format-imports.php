<?php

declare(strict_types=1);

/**
 * Group and sort top-level PHP `use` statements by architectural layer:
 *   1. Framework & Base Controller (Illuminate\*, App\Http\Controllers\Controller)
 *   2. Application Layer (Requests, Services, Libraries, Exports, Imports, Helpers, other App\*)
 *   3. Domain Models (App\Models\*)
 *   4. Third-Party Packages & Global Classes
 */

$targets = array_slice($argv, 1);
if ($targets === []) {
    $targets = ['app'];
}

$classify = static function (string $statement): int {
    $clean = trim(preg_replace('/^use\s+(?:function\s+|const\s+)?/i', '', $statement));

    if (
        str_starts_with($clean, 'Illuminate\\') ||
        $clean === 'App\\Http\\Controllers\\Controller;' ||
        str_starts_with($clean, 'App\\Http\\Controllers\\Controller ')
    ) {
        return 1;
    }

    if (str_starts_with($clean, 'App\\Models\\')) {
        return 3;
    }

    if (str_starts_with($clean, 'App\\')) {
        return 2;
    }

    return 4;
};

$formatFile = static function (string $path) use ($classify): bool {
    $original = file_get_contents($path);
    if ($original === false) {
        return false;
    }

    // Match the top-level import block right after `namespace ...;` and before class/interface/trait/enum declaration
    if (! preg_match(
        '/^(<\?php\R+(?:declare\([^)]+\);\R+)?namespace\s+[^;]+;\R+)((?:(?:use\s+[^;]+;|\s*)\R)+)(?=(?:\/\*[\s\S]*?\*\/\R|\/\/[^\r\n]*\R|#\[[^\]]+\]\R)*(?:final\s+|abstract\s+|readonly\s+)?(?:class|interface|trait|enum)\s)/m',
        $original,
        $m
    )) {
        return false;
    }

    $header = $m[1];
    $useBlock = $m[2];

    preg_match_all('/^use\s+[^;]+;/m', $useBlock, $uses);
    if (empty($uses[0])) {
        return false;
    }

    $groups = [1 => [], 2 => [], 3 => [], 4 => []];
    foreach ($uses[0] as $stmt) {
        $stmt = trim($stmt);
        $groups[$classify($stmt)][] = $stmt;
    }

    $renderedGroups = [];
    foreach ($groups as $items) {
        if ($items === []) {
            continue;
        }
        $items = array_values(array_unique($items));
        natcasesort($items);
        $renderedGroups[] = implode("\n", $items);
    }

    $newUseBlock = implode("\n\n", $renderedGroups) . "\n\n";
    $updated = substr($original, 0, strlen($header)) . $newUseBlock . substr($original, strlen($header) + strlen($useBlock));

    if ($updated === $original) {
        return false;
    }

    file_put_contents($path, $updated);

    return true;
};

$changed = 0;
foreach ($targets as $target) {
    if (is_file($target) && str_ends_with($target, '.php')) {
        if ($formatFile($target)) {
            $changed++;
        }

        continue;
    }

    if (! is_dir($target)) {
        continue;
    }

    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($target));
    foreach ($it as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        if ($formatFile($file->getPathname())) {
            $changed++;
        }
    }
}

echo "Grouped imports in {$changed} files.\n";
