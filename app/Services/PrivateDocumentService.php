<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    public function streamPrivateDocument(string $relativePath, string $downloadName = 'document'): StreamedResponse
    {
        abort_unless(str_starts_with($relativePath, 'private/'), 403, 'Invalid private document path.');

        $disk = Storage::disk(self::PRIVATE_DISK);
        abort_unless($disk->exists($relativePath), 404, 'Document file not found in private storage.');

        $mimeType = $disk->mimeType($relativePath) ?: 'application/octet-stream';
        $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
        $filename = $extension ? "{$downloadName}.{$extension}" : $downloadName;

        return $disk->response($relativePath, $filename, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
