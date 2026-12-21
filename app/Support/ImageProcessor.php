<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageProcessor
{
    /**
     * Convert an uploaded public-disk image to WebP and optionally create a 640px thumbnail.
     */
    public static function toWebp(string $relativePath, int $maxWidth = 1400, int $quality = 84): string
    {
        if (! function_exists('imagewebp')) {
            return $relativePath;
        }

        $disk = Storage::disk('public');
        $webpRelative = preg_replace('/\.[^.]+$/', '.webp', $relativePath);
        if (! $disk->exists($relativePath)) {
            return $disk->exists($webpRelative) ? $webpRelative : $relativePath;
        }

        $fullPath = $disk->path($relativePath);
        if (! is_writable(dirname($fullPath))) {
            return $relativePath;
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($ext === 'webp') {
            return $relativePath;
        }

        $info = @getimagesize($fullPath);
        if (! $info) {
            return $relativePath;
        }

        $source = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($fullPath),
            IMAGETYPE_PNG => @imagecreatefrompng($fullPath),
            IMAGETYPE_GIF => @imagecreatefromgif($fullPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($fullPath),
            default => null,
        };

        if (! $source) {
            return $relativePath;
        }

        $origW = imagesx($source);
        $origH = imagesy($source);

        if ($origW > $maxWidth) {
            $newW = $maxWidth;
            $newH = (int) round(($origH / $origW) * $newW);
            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            $source = $resized;
        } else {
            imagepalettetotruecolor($source);
            imagealphablending($source, true);
            imagesavealpha($source, true);
        }

        $webpRelative = preg_replace('/\.[^.]+$/', '.webp', $relativePath);
        $webpFull = $disk->path($webpRelative);
        imagewebp($source, $webpFull, $quality);

        if ($webpRelative !== $relativePath && $disk->exists($webpRelative)) {
            $disk->delete($relativePath);
        }

        return $webpRelative;
    }

    /**
     * Generate a clean 4:3 (800x600) dark-minimal placeholder WebP certificate image.
     */
    public static function createPlaceholderCertificate(string $slug, string $title, string $issuer): string
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('certificates');

        $relative = "certificates/{$slug}.webp";
        $fullPath = $disk->path($relative);

        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagewebp')) {
            return $relative;
        }

        $w = 800;
        $h = 600;
        $img = imagecreatetruecolor($w, $h);

        $bg = imagecolorallocate($img, 15, 15, 18);
        $border = imagecolorallocate($img, 36, 36, 44);
        $accent = imagecolorallocate($img, 29, 155, 240);
        $fg = imagecolorallocate($img, 250, 250, 250);
        $muted = imagecolorallocate($img, 161, 161, 170);

        imagefilledrectangle($img, 0, 0, $w, $h, $bg);
        imagerectangle($img, 24, 24, $w - 25, $h - 25, $border);
        imagerectangle($img, 32, 32, $w - 33, $h - 33, $border);
        imagefilledrectangle($img, 56, 64, 120, 68, $accent);

        imagestring($img, 4, 56, 86, 'CERTIFICATE PLACEHOLDER', $accent);
        imagestring($img, 5, 56, 220, substr($title, 0, 58), $fg);
        imagestring($img, 4, 56, 260, 'Issuer: '.substr($issuer, 0, 52), $muted);
        imagestring($img, 3, 56, 510, 'Upload official certificate via /admin', $muted);

        imagewebp($img, $fullPath, 88);
        imagedestroy($img);

        return $relative;
    }
}
