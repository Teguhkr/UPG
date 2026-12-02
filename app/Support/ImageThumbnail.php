<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class ImageThumbnail
{
    /**
     * Return a cached, resized WebP/JPEG thumbnail URL for a public storage image,
     * falling back safely to the original asset URL when resizing is unnecessary or unavailable.
     */
    public static function url(?string $relativePath, int $maxWidth = 800, int $quality = 82): ?string
    {
        if (! $relativePath) {
            return null;
        }

        if (str_starts_with($relativePath, 'http') || str_starts_with($relativePath, '/')) {
            return $relativePath;
        }

        $cleanPath = ltrim($relativePath, '/');
        $sourcePath = storage_path('app/public/' . $cleanPath);

        if (! is_file($sourcePath)) {
            return asset('storage/' . $cleanPath);
        }

        $mtime = @filemtime($sourcePath) ?: 0;
        $hash = md5($cleanPath . '|' . $mtime . '|' . $maxWidth);
        $canWebp = function_exists('imagewebp');
        $ext = $canWebp ? 'webp' : 'jpg';
        $thumbRel = "thumbnails/{$maxWidth}/{$hash}.{$ext}";
        $thumbAbs = storage_path('app/public/' . $thumbRel);

        if (is_file($thumbAbs)) {
            return asset('storage/' . $thumbRel);
        }

        $info = @getimagesize($sourcePath);
        if (! $info || empty($info[0]) || empty($info[1])) {
            return asset('storage/' . $cleanPath);
        }

        [$origW, $origH, $mimeType] = [$info[0], $info[1], $info['mime'] ?? ''];
        $fileSize = @filesize($sourcePath) ?: 0;

        // Skip thumbnailing if image is already compact enough for cards
        if ($origW <= $maxWidth && $fileSize <= 140 * 1024) {
            return asset('storage/' . $cleanPath);
        }

        // Guard GD against OOM on massive uncompressed images (> 25 MP) at request time
        if (! function_exists('imagecreatetruecolor') || ($origW * $origH) > 25_000_000) {
            return asset('storage/' . $cleanPath);
        }

        $src = match ($mimeType) {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png' => @imagecreatefrompng($sourcePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            'image/gif' => @imagecreatefromgif($sourcePath),
            default => false,
        };

        if (! $src) {
            return asset('storage/' . $cleanPath);
        }

        $targetW = min($origW, $maxWidth);
        $targetH = max(1, (int) round($origH * ($targetW / $origW)));

        $dst = imagecreatetruecolor($targetW, $targetH);
        if (! $dst) {
            imagedestroy($src);
            return asset('storage/' . $cleanPath);
        }

        // Preserve clean white background for transparent PNGs when saving as JPEG/WebP
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        File::ensureDirectoryExists(dirname($thumbAbs));

        $saved = $canWebp
            ? @imagewebp($dst, $thumbAbs, $quality)
            : @imagejpeg($dst, $thumbAbs, $quality);

        imagedestroy($src);
        imagedestroy($dst);

        return $saved && is_file($thumbAbs)
            ? asset('storage/' . $thumbRel)
            : asset('storage/' . $cleanPath);
    }
}
