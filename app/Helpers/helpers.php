<?php

if (!function_exists('secure_file_url')) {
    /**
     * Generate secure URL for uploaded file. Path is encrypted and not visible in browser.
     * Use for CV, images, photos, and any file stored in storage (public disk).
     *
     * @param string|null $path Relative path from storage disk 'public' (e.g. 'cv_files/xxx.pdf', 'uploads/photo.jpg')
     * @param bool $inline If true, add ?inline=1 for inline display (e.g. images in browser)
     * @return string|null Full URL or null if path empty
     */
    function secure_file_url(?string $path, bool $inline = false): ?string
    {
        if (empty($path)) {
            return null;
        }

        $token = \Illuminate\Support\Facades\Crypt::encryptString($path);
        $url = route('secure.file', ['token' => $token]);

        return $inline ? $url . '?inline=1' : $url;
    }
}
