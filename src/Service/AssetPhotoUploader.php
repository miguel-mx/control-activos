<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class AssetPhotoUploader
{
    private const WIDTH  = 180;
    private const HEIGHT = 180;

    public function __construct(private string $uploadsDir) {}

    public function upload(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType() ?? 'image/jpeg';
        $filename = bin2hex(random_bytes(16)) . '.jpg';
        $file->move($this->uploadsDir, $filename);
        $this->resize($this->uploadsDir . '/' . $filename, $mimeType);
        return $filename;
    }

    public function remove(string $filename): void
    {
        $path = $this->uploadsDir . '/' . $filename;
        if (file_exists($path)) {
            unlink($path);
        }
    }

    private function resize(string $path, string $mimeType): void
    {
        $src = match ($mimeType) {
            'image/png'  => imagecreatefrompng($path),
            'image/webp' => imagecreatefromwebp($path),
            default      => imagecreatefromjpeg($path),
        };

        if ($src === false) {
            return;
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        // Cover crop: scale uniformly so both dimensions are >= target, then center-crop
        $scale    = max(self::WIDTH / $origW, self::HEIGHT / $origH);
        $cropW    = (int) round(self::WIDTH  / $scale);
        $cropH    = (int) round(self::HEIGHT / $scale);
        $srcX     = (int) round(($origW - $cropW) / 2);
        $srcY     = (int) round(($origH - $cropH) / 2);

        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        $white  = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, self::WIDTH - 1, self::HEIGHT - 1, $white);

        imagecopyresampled($canvas, $src, 0, 0, $srcX, $srcY, self::WIDTH, self::HEIGHT, $cropW, $cropH);

        imagejpeg($canvas, $path, 85);

        imagedestroy($src);
        imagedestroy($canvas);
    }
}
