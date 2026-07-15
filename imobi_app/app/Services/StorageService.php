<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class StorageService
{
    protected string $disk;

    public function __construct(string $disk = 'public')
    {
        $this->disk = $disk;
    }

    public function storeUploadedFile(UploadedFile $file, string $path): string
    {
        $stored = $file->store($path, $this->disk);
        return $stored;
    }

    public function put(string $path, $contents): bool
    {
        return Storage::disk($this->disk)->put($path, $contents);
    }

    public function url(string $path): string
    {
        return Storage::disk($this->disk)->url($path);
    }

    public function delete(string $path): bool
    {
        return Storage::disk($this->disk)->delete($path);
    }
}
