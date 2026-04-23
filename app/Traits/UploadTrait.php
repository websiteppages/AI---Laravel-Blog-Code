<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait UploadTrait
{
    public function uploadFile(
        UploadedFile $file,
        string $directory = 'uploads',
        string $disk = 'public'
    ): string {
        $filename = Str::slug(
            pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
        ) . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        return $file->storeAs($directory, $filename, $disk);
    }

    public function deleteFile(?string $path, string $disk = 'public'): bool
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }
        return false;
    }

    public function replaceFile(
        UploadedFile $newFile,
        ?string $oldPath,
        string $directory = 'uploads',
        string $disk = 'public'
    ): string {
        $this->deleteFile($oldPath, $disk);
        return $this->uploadFile($newFile, $directory, $disk);
    }

    public function fileUrl(?string $path, string $disk = 'public'): ?string
    {
        if (!$path) return null;
        return Storage::disk($disk)->url($path);
    }
}
