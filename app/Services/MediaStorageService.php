<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

final class MediaStorageService
{
    public const DISK = 'public';

    public const MAX_IMAGE_BYTES = 2 * 1024 * 1024;

    public const MAX_DOCUMENT_BYTES = 10 * 1024 * 1024;

    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_IMAGES = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/webp' => ['webp'],
    ];

    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_DOCUMENTS = [
        'application/pdf' => ['pdf'],
    ];

    public static function publicUrl(?string $path, string $fallback = ''): string
    {
        if ($path === null || trim($path) === '') {
            return $fallback;
        }

        $trimmed = trim($path);
        if (str_starts_with($trimmed, '/') || str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        return '/storage/'.ltrim(str_replace('\\', '/', $trimmed), '/');
    }

    public function storeImage(UploadedFile $file, string $directory = 'media'): string
    {
        return $this->storeValidated(
            $file,
            $directory,
            self::ALLOWED_IMAGES,
            self::MAX_IMAGE_BYTES,
            'image'
        );
    }

    public function storeDocument(UploadedFile $file, string $directory = 'documents'): string
    {
        return $this->storeValidated(
            $file,
            $directory,
            self::ALLOWED_DOCUMENTS,
            self::MAX_DOCUMENT_BYTES,
            'document'
        );
    }

    public function replaceImage(UploadedFile $file, ?string $oldPath, string $directory = 'media'): string
    {
        $newPath = $this->storeImage($file, $directory);

        if ($oldPath !== null && $oldPath !== $newPath) {
            $this->delete($oldPath);
        }

        return $newPath;
    }

    public function replaceDocument(UploadedFile $file, ?string $oldPath, string $directory = 'documents'): string
    {
        $newPath = $this->storeDocument($file, $directory);

        if ($oldPath !== null && $oldPath !== $newPath) {
            $this->delete($oldPath);
        }

        return $newPath;
    }

    public function delete(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        // Refuse deletion outside disk root or path traversal attempts.
        if (str_contains($normalized, '..')) {
            return false;
        }

        if (! Storage::disk(self::DISK)->exists($normalized)) {
            return false;
        }

        return Storage::disk(self::DISK)->delete($normalized);
    }

    /**
     * @param  array<string, list<string>>  $allowlist
     */
    private function storeValidated(
        UploadedFile $file,
        string $directory,
        array $allowlist,
        int $maxBytes,
        string $kind,
    ): string {
        if (! $file->isValid()) {
            throw new InvalidArgumentException("Invalid {$kind} upload.");
        }

        $size = $file->getSize();
        if ($size === false || $size <= 0 || $size > $maxBytes) {
            throw new InvalidArgumentException("Uploaded {$kind} exceeds maximum allowed size.");
        }

        $mime = strtolower((string) $file->getMimeType());
        if (! array_key_exists($mime, $allowlist)) {
            throw new InvalidArgumentException("Unsupported {$kind} MIME type.");
        }

        $clientExtension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = $allowlist[$mime];

        $safeExtension = in_array($clientExtension, $allowedExtensions, true)
            ? $clientExtension
            : $allowedExtensions[0];

        $cleanDirectory = trim(str_replace('\\', '/', $directory), '/');
        if ($cleanDirectory === '' || str_contains($cleanDirectory, '..')) {
            throw new InvalidArgumentException('Invalid storage directory.');
        }

        $filename = Str::uuid()->toString().'.'.$safeExtension;
        $stored = $file->storeAs($cleanDirectory, $filename, self::DISK);

        if ($stored === false) {
            throw new InvalidArgumentException("Failed to store uploaded {$kind}.");
        }

        return $stored;
    }
}
