<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan foto unggahan penjual. Foto lebih lebar dari 1600 px diperkecil dan
 * disimpan sebagai JPEG supaya halaman katalog tidak berat di HP. Lebar dan tinggi
 * dicatat untuk atribut width/height di <img> (mencegah layout bergeser).
 */
class ImageStore
{
    public const MAX = 1600;

    /** @return array{path:string, width:int, height:int} */
    public static function put(UploadedFile $file, string $dir, string $disk = 'public'): array
    {
        [$w, $h] = getimagesize($file->getRealPath()) ?: [0, 0];
        $source = match ($file->getMimeType()) {
            'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
            'image/png' => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => @imagecreatefromwebp($file->getRealPath()),
            default => false,
        };

        if (! $source || $w === 0) {
            $path = $file->store($dir, $disk);

            return ['path' => $path, 'width' => $w, 'height' => $h];
        }

        if ($file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')) {
            $source = self::orient($source, $file->getRealPath(), $w, $h);
        }

        $scale = min(1, self::MAX / max($w, $h));
        $nw = (int) round($w * $scale);
        $nh = (int) round($h * $scale);
        $canvas = imagecreatetruecolor($nw, $nh);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagejpeg($canvas, null, 84);
        $bytes = ob_get_clean();

        $path = trim($dir, '/').'/'.Str::random(32).'.jpg';
        Storage::disk($disk)->put($path, $bytes);

        return ['path' => $path, 'width' => $nw, 'height' => $nh];
    }

    /** Foto HP sering menyimpan rotasi di EXIF. Diputar dulu supaya tidak tampil miring. */
    private static function orient($image, string $file, int &$w, int &$h)
    {
        $exif = @exif_read_data($file);
        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180, 6 => -90, 8 => 90, default => 0,
        };
        if ($angle !== 0) {
            $image = imagerotate($image, $angle, 0);
            $w = imagesx($image);
            $h = imagesy($image);
        }

        return $image;
    }
}
