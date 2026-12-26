<?php

namespace App\Libraries;

use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorageLibrary
{
    public static function instance(): self
    {
        static $instance = null;

        return $instance ??= new self;
    }

    /**
     * Sanitize folder identifier to strictly alphanumeric, underscore, and hyphen (anti path-traversal).
     */
    public function sanitizeFolder(?string $folder): string
    {
        $clean = preg_replace('/[^A-Za-z0-9_-]/', '', trim((string) $folder)) ?? '';

        return $clean;
    }

    /**
     * Sanitize an incoming filename so directory traversal characters (`../`, `/`, `\`) are impossible.
     */
    public function sanitizeFilename(?string $filename): string
    {
        $base = basename(str_replace('\\', '/', trim((string) $filename)));

        if ($base === '' || $base === '.' || $base === '..') {
            return '';
        }

        return preg_replace('/[^A-Za-z0-9._ -]/', '_', $base) ?? '';
    }

    /**
     * Generate a unique, filesystem-safe filename preserving the original sanitized name.
     */
    public function makeUniqueFilename(UploadedFile $file, bool $keepOriginalName = false): string
    {
        $safeOriginal = $this->sanitizeFilename($file->getClientOriginalName());

        if ($safeOriginal === '') {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
            $safeOriginal = 'file.' . $ext;
        }

        return $keepOriginalName
            ? $safeOriginal
            : Str::random(15) . '-' . $safeOriginal;
    }

    /**
     * Upload a file into a temporary directory (optionally inside a sanitized subfolder).
     *
     * @return array{filename: string, path: string, extension: string, size: int, mime: string|null}
     */
    public function uploadTemp(UploadedFile $file, string $tempBaseDir, ?string $subFolder = null): array
    {
        $dir = $this->joinPath($tempBaseDir, $subFolder !== null ? $this->sanitizeFolder($subFolder) : null);
        $filename = $this->makeUniqueFilename($file);
        $storedPath = $file->storeAs($dir, $filename);

        return [
            'filename' => $filename,
            'path' => $storedPath,
            'extension' => strtolower($file->getClientOriginalExtension()),
            'size' => (int) $file->getSize(),
            'mime' => $file->getMimeType(),
        ];
    }

    /**
     * Delete a single temporary file and automatically remove the temporary subfolder when empty.
     */
    public function deleteTemp(string $tempBaseDir, ?string $filename, ?string $subFolder = null): bool
    {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            return false;
        }

        $safeSub = $subFolder !== null ? $this->sanitizeFolder($subFolder) : null;
        $dir = $this->joinPath($tempBaseDir, $safeSub);
        $filePath = $this->joinPath($dir, $safeName);

        if (! Storage::exists($filePath)) {
            return false;
        }

        $deleted = Storage::delete($filePath);

        if ($safeSub !== null && $safeSub !== '' && count(Storage::files($dir)) === 0) {
            Storage::deleteDirectory($dir);
        }

        return $deleted;
    }

    /**
     * Move all files from a temporary subfolder into a permanent directory,
     * optionally replacing a previous file, and clean up the temporary subfolder.
     *
     * @return array<int, array{filename: string, extension: string, size: int, path: string}>
     */
    public function commitTempFolder(
        string $tempBaseDir,
        ?string $subFolder,
        string $permanentDir,
        bool $replaceExisting = false,
        ?string $oldFilename = null
    ): array {
        $safeSub = $this->sanitizeFolder($subFolder);

        if ($safeSub === '') {
            return [];
        }

        $tempDir = $this->joinPath($tempBaseDir, $safeSub);
        $allFiles = Storage::files($tempDir);

        if ($allFiles === []) {
            return [];
        }

        $committed = [];
        $permDir = $this->normalizeDir($permanentDir);

        foreach ($allFiles as $tempFilePath) {
            $filename = basename($tempFilePath);
            $size = (int) Storage::size($tempFilePath);
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $targetPath = $this->joinPath($permDir, $filename);

            if ($replaceExisting && $oldFilename) {
                $this->deletePermanent($permDir, $oldFilename);
                $oldFilename = null;
            }

            if (Storage::exists($targetPath)) {
                Storage::delete($targetPath);
            }

            Storage::copy($tempFilePath, $targetPath);

            $committed[] = [
                'filename' => $filename,
                'extension' => $extension,
                'size' => $size,
                'path' => $targetPath,
            ];
        }

        Storage::deleteDirectory($tempDir);

        return $committed;
    }

    /**
     * Move a single named file from a flat temp directory to a permanent directory.
     *
     * @return array{filename: string, extension: string, size: int, path: string}|null
     */
    public function commitTempFile(
        string $tempBaseDir,
        ?string $filename,
        string $permanentDir,
        ?string $oldFilename = null
    ): ?array {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            return null;
        }

        $tempPath = $this->joinPath($tempBaseDir, $safeName);
        $permDir = $this->normalizeDir($permanentDir);
        $targetPath = $this->joinPath($permDir, $safeName);

        if (Storage::exists($tempPath)) {
            if ($oldFilename && $oldFilename !== $safeName) {
                $this->deletePermanent($permDir, $oldFilename);
            }

            if (Storage::exists($targetPath)) {
                Storage::delete($targetPath);
            }

            Storage::copy($tempPath, $targetPath);
            Storage::delete($tempPath);
        } elseif (! Storage::exists($targetPath)) {
            return null;
        }

        return [
            'filename' => $safeName,
            'extension' => strtolower(pathinfo($safeName, PATHINFO_EXTENSION)),
            'size' => (int) Storage::size($targetPath),
            'path' => $targetPath,
        ];
    }

    /**
     * Upload directly into a permanent directory, optionally removing an old file.
     *
     * @return array{filename: string, path: string, extension: string, size: int, mime: string|null}
     */
    public function uploadDirect(
        UploadedFile $file,
        string $permanentDir,
        ?string $oldFilename = null,
        bool $keepOriginalName = false
    ): array {
        $permDir = $this->normalizeDir($permanentDir);
        $filename = $this->makeUniqueFilename($file, $keepOriginalName);

        if ($keepOriginalName && Storage::exists($this->joinPath($permDir, $filename))) {
            $filename = Str::random(10) . '-' . $filename;
        }

        $storedPath = $file->storeAs($permDir, $filename);

        if ($oldFilename && $oldFilename !== $filename) {
            $this->deletePermanent($permDir, $oldFilename);
        }

        return [
            'filename' => $filename,
            'path' => $storedPath,
            'extension' => strtolower($file->getClientOriginalExtension()),
            'size' => (int) $file->getSize(),
            'mime' => $file->getMimeType(),
        ];
    }

    /**
     * Delete a file from permanent storage safely.
     */
    public function deletePermanent(string $permanentDir, ?string $filename): bool
    {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            return false;
        }

        $path = $this->joinPath($permanentDir, $safeName);

        if (! Storage::exists($path)) {
            return false;
        }

        return Storage::delete($path);
    }

    /**
     * Delete an entire permanent subdirectory safely.
     */
    public function deleteDirectory(string $baseDir, string|int $subDir): bool
    {
        $safeSub = $this->sanitizeFolder((string) $subDir);

        if ($safeSub === '') {
            return false;
        }

        $path = $this->joinPath($baseDir, $safeSub);

        if (! Storage::exists($path)) {
            return false;
        }

        return Storage::deleteDirectory($path);
    }

    /**
     * Download a file from storage or abort 404 when missing.
     */
    public function download(string $permanentDir, ?string $filename, ?string $downloadName = null): StreamedResponse
    {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            abort(404);
        }

        $path = $this->joinPath($permanentDir, $safeName);

        if (! Storage::exists($path)) {
            abort(404);
        }

        return Storage::download($path, $downloadName ?: $safeName);
    }

    /**
     * Serve an image inline with accurate MIME type detection.
     */
    public function inlineImage(string $permanentDir, ?string $filename): Response
    {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            abort(404);
        }

        $path = $this->joinPath($permanentDir, $safeName);

        if (! Storage::exists($path)) {
            abort(404);
        }

        $mime = Storage::mimeType($path) ?: 'image/jpeg';

        return response(Storage::get($path), 200)
            ->header('Content-Type', $mime)
            ->header('Cache-Control', 'private, max-age=3600');
    }

    public function exists(string $dir, ?string $filename): bool
    {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            return false;
        }

        return Storage::exists($this->joinPath($dir, $safeName));
    }

    public function toBase64(string $dir, ?string $filename): string
    {
        $safeName = $this->sanitizeFilename($filename);

        if ($safeName === '') {
            return '';
        }

        $path = $this->joinPath($dir, $safeName);

        if (! Storage::exists($path)) {
            return '';
        }

        return base64_encode((string) Storage::get($path));
    }

    private function normalizeDir(string $dir): string
    {
        return trim($dir, '/');
    }

    private function joinPath(string $base, ?string ...$segments): string
    {
        $parts = [$this->normalizeDir($base)];

        foreach ($segments as $segment) {
            if ($segment !== null && $segment !== '') {
                $parts[] = trim($segment, '/');
            }
        }

        return implode('/', array_filter($parts, fn ($p) => $p !== ''));
    }
}
