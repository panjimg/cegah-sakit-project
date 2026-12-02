<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageUploadService
{
    public function store(UploadedFile $upload, string $directory): string
    {
        $path = $upload->store($directory, 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Gagal menyimpan gambar yang diunggah.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Gagal menghapus gambar lama.');
        }
    }
}
