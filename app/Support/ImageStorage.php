<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    public static function disk(): string
    {
        return (string) config('filesystems.default');
    }

    public static function store(?UploadedFile $file, string $directory): ?string
    {
        if ($file === null) {
            return null;
        }

        return $file->store($directory, self::disk());
    }

    public static function replace(?UploadedFile $file, string $directory, ?string $oldPath): ?string
    {
        $newPath = self::store($file, $directory);

        if ($newPath === null) {
            return $oldPath;
        }

        self::delete($oldPath);

        return $newPath;
    }

    public static function delete(?string $path): void
    {
        if ($path === null || $path === '' || str_starts_with($path, 'images/')) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk(self::disk())->delete($path);
    }

    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }
}
