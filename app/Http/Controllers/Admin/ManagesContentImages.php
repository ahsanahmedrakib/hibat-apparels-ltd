<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

trait ManagesContentImages
{
    private function storeUploadedImage(UploadedFile $image, string $directory, string $disk): string
    {
        $path = $image->storePubliclyAs($directory, $this->availableFilename($image, $directory, $disk), $disk);

        if ($path === false) {
            throw new RuntimeException('Unable to store the uploaded image.');
        }

        return $path;
    }

    private function availableFilename(UploadedFile $image, string $directory, string $disk): string
    {
        $originalName = basename($image->getClientOriginalName());
        $originalName = preg_replace('/[^A-Za-z0-9._-]+/', '-', $originalName) ?: 'image';

        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $baseName = pathinfo($originalName, PATHINFO_FILENAME) ?: 'image';
        $candidate = $originalName;
        $suffix = 1;

        while (Storage::disk($disk)->exists($directory.'/'.$candidate)) {
            $candidate = $baseName.'-'.$suffix++.($extension !== '' ? '.'.$extension : '');
        }

        return $candidate;
    }

    private function deleteImage(?string $image): void
    {
        if ($image === null || ! str_starts_with($image, 'images/content/')) {
            return;
        }

        Storage::disk('content')->delete(substr($image, strlen('images/content/')));
    }
}
