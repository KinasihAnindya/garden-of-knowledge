<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadedImage
{
    /**
     * Convert an uploaded image into a compact Data URL for database storage.
     */
    public static function toDataUrl(UploadedFile $file, int $maxWidth = 1200, int $quality = 82): string
    {
        $raw = $file->get();
        $mime = $file->getMimeType() ?: 'image/jpeg';

        if ($mime === 'image/svg+xml' || ! function_exists('imagecreatefromstring')) {
            return self::encodeDataUrl($mime, $raw);
        }

        $source = @imagecreatefromstring($raw);

        if ($source === false) {
            return self::encodeDataUrl($mime, $raw);
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width > $maxWidth && $height > 0) {
            $targetWidth = $maxWidth;
            $targetHeight = max(1, (int) round($height * ($maxWidth / $width)));
        } else {
            $targetWidth = $width;
            $targetHeight = $height;
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($canvas === false) {
            imagedestroy($source);

            return self::encodeDataUrl($mime, $raw);
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        imagedestroy($source);

        ob_start();

        if (function_exists('imagewebp')) {
            imagewebp($canvas, null, $quality);
            $outputMime = 'image/webp';
        } elseif (function_exists('imagejpeg')) {
            imagejpeg($canvas, null, $quality);
            $outputMime = 'image/jpeg';
        } else {
            ob_end_clean();
            imagedestroy($canvas);

            return self::encodeDataUrl($mime, $raw);
        }

        $encoded = ob_get_clean();
        imagedestroy($canvas);

        if (! is_string($encoded) || $encoded === '') {
            return self::encodeDataUrl($mime, $raw);
        }

        return self::encodeDataUrl($outputMime, $encoded);
    }

    /**
     * Delete a legacy local public-disk file if the given URL points to /storage/{folder}/.
     */
    public static function deleteIfLocal(?string $url, string $folder): void
    {
        if (! $url || str_starts_with($url, 'data:')) {
            return;
        }

        $prefix = '/storage/'.trim($folder, '/').'/';
        $urlPath = parse_url($url, PHP_URL_PATH);

        if (! is_string($urlPath) || ! str_starts_with($urlPath, $prefix)) {
            return;
        }

        $filename = basename($urlPath);

        if ($filename !== '' && $filename !== '.' && $filename !== '..') {
            Storage::disk('public')->delete(trim($folder, '/').'/'.$filename);
        }
    }

    private static function encodeDataUrl(string $mime, string $binary): string
    {
        return 'data:'.$mime.';base64,'.base64_encode($binary);
    }
}
