<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores uploaded images as optimized WebP files (full size + thumbnail).
 *
 *   public/images/{dir}/{name}.webp          – max 1200px wide
 *   public/images/{dir}/thumbs/{name}.webp   – max 400px wide (listing cards)
 *
 * Uses PHP's GD extension (bundled with XAMPP), so no extra package is needed.
 */
class ImageService
{
    private const CONVERTIBLE = ['jpg', 'jpeg', 'png', 'gif', 'jfif', 'bmp', 'webp'];

    public function supportsWebp(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromstring');
    }

    /** Save an upload and return the stored file name (relative to public/images/{dir}). */
    public function store(UploadedFile $file, string $dir = 'products'): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $base = Str::limit($base, 60, '').'-'.Str::lower(Str::random(6));

        if (! $this->supportsWebp()) {
            $name = $base.'.'.strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($this->path($dir), $name);

            return $name;
        }

        $name = $base.'.webp';
        $this->encode($file->getRealPath(), $dir, $name);

        return $name;
    }

    /** Convert an image that already lives in public/images/{dir}. Returns the new file name. */
    public function convertExisting(string $dir, string $file): ?string
    {
        $source = $this->path($dir).DIRECTORY_SEPARATOR.$file;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (! is_file($source) || ! in_array($ext, self::CONVERTIBLE, true) || ! $this->supportsWebp()) {
            return null;
        }

        $name = pathinfo($file, PATHINFO_FILENAME).'.webp';
        $this->encode($source, $dir, $name);

        return $name;
    }

    public function delete(string $dir, ?string $file): void
    {
        if (! $file || $file === 'default.png') {
            return;
        }

        File::delete([
            $this->path($dir).DIRECTORY_SEPARATOR.$file,
            $this->path($dir.'/thumbs').DIRECTORY_SEPARATOR.$file,
        ]);
    }

    /** Public URL; falls back to the full image if no thumbnail exists. */
    public function url(string $dir, ?string $file, string $size = 'full'): string
    {
        if (! $file) {
            return asset('dist/img/placeholder.svg');
        }

        if ($size === 'thumb' && is_file($this->path($dir.'/thumbs').DIRECTORY_SEPARATOR.$file)) {
            return asset('images/'.$dir.'/thumbs/'.rawurlencode($file));
        }

        return asset('images/'.$dir.'/'.rawurlencode($file));
    }

    private function encode(string $sourcePath, string $dir, string $name): void
    {
        $data = @file_get_contents($sourcePath);
        $image = $data !== false ? @imagecreatefromstring($data) : false;

        if (! $image) {
            throw new RuntimeException("Unsupported or corrupt image: {$sourcePath}");
        }

        $quality = (int) config('shop.images.quality', 80);

        File::ensureDirectoryExists($this->path($dir));
        File::ensureDirectoryExists($this->path($dir.'/thumbs'));

        $this->saveResized($image, (int) config('shop.images.max_width', 1200), $this->path($dir).DIRECTORY_SEPARATOR.$name, $quality);
        $this->saveResized($image, (int) config('shop.images.thumb_width', 400), $this->path($dir.'/thumbs').DIRECTORY_SEPARATOR.$name, $quality);

        imagedestroy($image);
    }

    private function saveResized(\GdImage $image, int $maxWidth, string $target, int $quality): void
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width > $maxWidth) {
            $newHeight = (int) round($height * $maxWidth / $width);
            $canvas = imagecreatetruecolor($maxWidth, $newHeight);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopyresampled($canvas, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
        } else {
            $canvas = imagecreatetruecolor($width, $height);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopy($canvas, $image, 0, 0, 0, 0, $width, $height);
        }

        imagewebp($canvas, $target, $quality);
        imagedestroy($canvas);
    }

    private function path(string $dir): string
    {
        return public_path('images/'.trim($dir, '/'));
    }
}
