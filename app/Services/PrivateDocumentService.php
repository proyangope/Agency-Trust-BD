<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PrivateDocumentService
{
    public const PRIVATE_DISK = 'local';

    public const PUBLIC_DISK = 'public';

    /**
     * Store confidential verification/evidence documents strictly on private disk
     * outside public webroot so only authenticated ADMIN users can access them.
     */
    public function storePrivate(UploadedFile $file, string $directory, ?string $existingPath = null): string
    {
        $path = $file->store('private/' . trim($directory, '/'), self::PRIVATE_DISK);

        if ($existingPath && Storage::disk(self::PRIVATE_DISK)->exists($existingPath)) {
            Storage::disk(self::PRIVATE_DISK)->delete($existingPath);
        }

        return $path;
    }

    /**
     * Store public branding assets (such as agency logo) on the public disk.
     */
    public function storePublic(UploadedFile $file, string $directory, ?string $existingPath = null): string
    {
        $path = $file->store(trim($directory, '/'), self::PUBLIC_DISK);

        if ($existingPath && Storage::disk(self::PUBLIC_DISK)->exists($existingPath)) {
            Storage::disk(self::PUBLIC_DISK)->delete($existingPath);
        }

        return $path;
    }

    public function streamPrivateDocument(string $relativePath, string $downloadName = 'document'): Response
    {
        $this->assertSafePrivatePath($relativePath);

        $disk = Storage::disk(self::PRIVATE_DISK);
        abort_unless($disk->exists($relativePath), 404, 'Document file not found in private storage.');

        $mimeType = $disk->mimeType($relativePath) ?: 'application/octet-stream';
        $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
        $filename = $extension ? "{$downloadName}.{$extension}" : $downloadName;
        $safeFilename = str_replace(['"', '\\'], '', $filename);

        $headers = [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ];

        if (method_exists($disk, 'path') && is_file($disk->path($relativePath))) {
            return response()->file($disk->path($relativePath), $headers);
        }

        return $disk->response($relativePath, $safeFilename, $headers);
    }

    /**
     * Return a base64-encoded JSON payload for in-page modal preview so browsers
     * or extensions cannot intercept/abort inline PDF HTTP responses.
     *
     * @return array{filename: string, mime_type: string, data_base64: string}
     */
    public function previewPayload(string $relativePath, string $downloadName = 'document'): array
    {
        $this->assertSafePrivatePath($relativePath);

        $disk = Storage::disk(self::PRIVATE_DISK);
        abort_unless($disk->exists($relativePath), 404, 'Document file not found in private storage.');

        $contents = $disk->get($relativePath);
        abort_if($contents === null, 404, 'Document file not found in private storage.');

        $mimeType = $disk->mimeType($relativePath) ?: 'application/octet-stream';
        $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
        $filename = $extension ? "{$downloadName}.{$extension}" : $downloadName;
        $safeFilename = str_replace(['"', '\\'], '', $filename);

        return [
            'filename' => $safeFilename,
            'mime_type' => $mimeType,
            'data_base64' => base64_encode($contents),
        ];
    }

    private function assertSafePrivatePath(string $relativePath): void
    {
        $isSafe = str_starts_with($relativePath, 'private/')
            && ! str_contains($relativePath, '..')
            && ! str_contains($relativePath, '\\')
            && ! str_contains($relativePath, "\0");

        abort_unless($isSafe, 403, 'Invalid private document path.');
    }
}
