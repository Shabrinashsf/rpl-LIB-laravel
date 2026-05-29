<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileStorageService
{
    private array $pendingOperations = [];
    private bool $inTransaction = false;

    public function uploadFile(UploadedFile $file, string $folder, ?string $filename = null, string $disk = 'public'): string
    {
        $filename = $filename ?? $file->hashName();
        $path = $file->storeAs($folder, $filename, $disk);

        if ($this->inTransaction) {
            $this->pendingOperations[] = ['type' => 'upload', 'path' => $path, 'disk' => $disk];
        }

        return $path;
    }

    public function deleteFile(string $path, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    public function getPublicUrl(string $path, string $disk = 'public'): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if ($disk === 's3') {
            $url = config('filesystems.disks.s3.url', '');
            if ($url) {
                return rtrim($url, '/') . '/' . ltrim($path, '/');
            }
            return Storage::disk($disk)->url($path);
        }

        return url('api/v1/assets/' . ltrim($path, '/'));
    }

    public function begin(): self
    {
        $this->pendingOperations = [];
        $this->inTransaction = true;
        return $this;
    }

    public function commit(): void
    {
        $this->pendingOperations = [];
        $this->inTransaction = false;
    }

    public function rollback(): void
    {
        foreach (array_reverse($this->pendingOperations) as $op) {
            if ($op['type'] === 'upload') {
                Storage::disk($op['disk'])->delete($op['path']);
            }
        }
        $this->commit();
    }
}