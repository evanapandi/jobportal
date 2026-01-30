<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SecureFileController extends Controller
{
    /**
     * Allowed path prefixes for served files (relative to storage disk 'public').
     * Prevents directory traversal and limits access to upload directories only.
     */
    protected array $allowedPrefixes = [
        'cv_files/',
        'uploads/',
        'images/',
        'photos/',
    ];

    /**
     * Serve file via encrypted token. URL does not expose real storage path.
     * Use for CV, images, and any uploaded files.
     */
    public function show(Request $request, string $token): StreamedResponse
    {
        try {
            $path = Crypt::decryptString($token);
        } catch (\Illuminate\Contracts\Encryption\DecryptException) {
            abort(404, 'File not found');
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (!$this->isPathAllowed($path)) {
            abort(403, 'Access denied');
        }

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File not found');
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        $mimeType = $disk->mimeType($path);
        $filename = basename($path);

        return $disk->response($path, $filename, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => $request->boolean('inline') ? 'inline' : 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Ensure path is under allowed prefixes and has no directory traversal.
     */
    protected function isPathAllowed(string $path): bool
    {
        if (str_contains($path, '..')) {
            return false;
        }

        foreach ($this->allowedPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
