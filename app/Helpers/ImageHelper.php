<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Compress and resize an uploaded image before storing it on disk.
     * Falls back to standard Laravel store() if GD is unavailable or fails.
     */
    public static function compressAndStore(
        UploadedFile $file,
        string $folder,
        string $disk = 'public',
        int $maxWidth = 1200,
        int $quality = 75
    ): string {
        if (!function_exists('imagecreatefromstring')) {
            return $file->store($folder, $disk);
        }

        try {
            $raw = @file_get_contents($file->getRealPath());
            if ($raw === false) {
                return $file->store($folder, $disk);
            }

            $src = @imagecreatefromstring($raw);
            if (!$src) {
                return $file->store($folder, $disk);
            }

            // Fix EXIF orientation for JPEG photos (e.g. mobile selfies)
            $mime = strtolower((string) $file->getMimeType());
            if (str_contains($mime, 'jpeg') || str_contains($mime, 'jpg')) {
                if (function_exists('exif_read_data')) {
                    $exif = @exif_read_data($file->getRealPath());
                    if (!empty($exif['Orientation'])) {
                        switch ((int) $exif['Orientation']) {
                            case 3:
                                $src = imagerotate($src, 180, 0);
                                break;
                            case 6:
                                $src = imagerotate($src, -90, 0);
                                break;
                            case 8:
                                $src = imagerotate($src, 90, 0);
                                break;
                        }
                    }
                }
            }

            $origWidth = imagesx($src);
            $origHeight = imagesy($src);

            if ($origWidth > $maxWidth && $origWidth > 0) {
                $newWidth = $maxWidth;
                $newHeight = (int) round(($origHeight * $maxWidth) / $origWidth);
            } else {
                $newWidth = $origWidth;
                $newHeight = $origHeight;
            }

            $dst = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency for PNG/WebP, or flatten onto white for JPEG
            $isPng = str_contains($mime, 'png');
            if ($isPng) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
            } else {
                $white = imagecolorallocate($dst, 255, 255, 255);
                imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $white);
            }

            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            ob_start();
            if ($isPng) {
                // PNG compression level 0..9 (7 gives strong compression with good speed)
                imagepng($dst, null, 7);
                $ext = 'png';
            } else {
                imagejpeg($dst, null, $quality);
                $ext = 'jpg';
            }
            $encoded = ob_get_clean();

            imagedestroy($src);
            imagedestroy($dst);

            if ($encoded === false || $encoded === '') {
                return $file->store($folder, $disk);
            }

            $filename = trim($folder, '/') . '/' . Str::random(40) . '.' . $ext;
            Storage::disk($disk)->put($filename, $encoded);

            return $filename;
        } catch (\Throwable $e) {
            return $file->store($folder, $disk);
        }
    }
}
