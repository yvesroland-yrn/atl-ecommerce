<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Prépare une image téléversée pour être stockée en base : redimensionnée (1200 px max)
 * et convertie en WebP quand GD le permet. Renvoie [données base64, type MIME].
 */
class ImageUpload
{
    public const MAX_SIDE = 1200;

    /** @return array{0: string, 1: string} */
    public static function encode(UploadedFile $file): array
    {
        $raw = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'image/jpeg';

        if (function_exists('imagecreatefromstring') && ($img = @imagecreatefromstring($raw))) {
            [$w, $h] = [imagesx($img), imagesy($img)];
            $ratio = min(1, self::MAX_SIDE / max($w, $h));
            if ($ratio < 1) {
                $resized = imagecreatetruecolor((int) round($w * $ratio), (int) round($h * $ratio));
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $img, 0, 0, 0, 0, imagesx($resized), imagesy($resized), $w, $h);
                imagedestroy($img);
                $img = $resized;
            }
            ob_start();
            if (function_exists('imagewebp')) {
                imagewebp($img, null, 82);
                $mime = 'image/webp';
            } else {
                imagejpeg($img, null, 85);
                $mime = 'image/jpeg';
            }
            $raw = ob_get_clean();
            imagedestroy($img);
        }

        return [base64_encode($raw), $mime];
    }
}
