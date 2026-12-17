<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DebtorPhotoStorage
{
    public const PROFILE_DIR    = 'private/profiles';
    public const ID_DIR         = 'private/ids';
    public const PROFILE_PREFIX = 'profile_';
    public const ID_PREFIX      = 'id_';

    public static function save(?UploadedFile $file, ?string $debtorName, string $dir, string $prefix): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        $folder = public_path($dir);
        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        $name = self::uniqueName($folder, $prefix . self::slug($debtorName), $ext);
        $file->move($folder, $name);

        return $dir . '/' . $name;
    }

    public static function replace(?UploadedFile $file, ?string $oldPath, ?string $debtorName, string $dir, string $prefix): ?string
    {
        $new = self::save($file, $debtorName, $dir, $prefix);
        if ($new === null) {
            return $oldPath;
        }
        self::delete($oldPath);
        return $new;
    }

    public static function rename(?string $oldPath, ?string $debtorName, string $dir, string $prefix): ?string
    {
        $full = self::safeFullPath($oldPath);
        if (!$full) {
            return $oldPath;
        }

        $folder = dirname($full);
        $ext    = pathinfo($full, PATHINFO_EXTENSION);
        $name   = self::uniqueName($folder, $prefix . self::slug($debtorName), $ext, $full);

        if ($name === basename($full)) {
            return $oldPath;
        }

        rename($full, $folder . DIRECTORY_SEPARATOR . $name);
        return $dir . '/' . $name;
    }

    public static function delete(?string $path): void
    {
        $full = self::safeFullPath($path);
        if ($full) {
            @unlink($full);
        }
    }

    private static function slug(?string $name): string
    {
        return Str::slug($name ?? '') ?: 'debtor';
    }

    private static function uniqueName(string $folder, string $base, string $ext, ?string $ignoreFull = null): string
    {
        $candidate = "{$base}.{$ext}";
        $i = 2;
        while (true) {
            $full = $folder . DIRECTORY_SEPARATOR . $candidate;
            if (!file_exists($full) || ($ignoreFull && realpath($full) === realpath($ignoreFull))) {
                return $candidate;
            }
            $candidate = "{$base}-{$i}.{$ext}";
            $i++;
        }
    }

    private static function safeFullPath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        $root = realpath(public_path('private'));
        $full = realpath(public_path($path));

        if ($root && $full && is_file($full) && str_starts_with($full, $root . DIRECTORY_SEPARATOR)) {
            return $full;
        }
        return null;
    }
}