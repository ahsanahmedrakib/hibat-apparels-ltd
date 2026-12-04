<?php

namespace App\Models;

use App\Enums\SocialCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class SocialImage extends Model
{
    protected $fillable = [
        'category',
        'path',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'category' => SocialCategory::class,
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function storagePath(): string
    {
        $legacyPrefix = 'social/';

        return str_starts_with($this->path, $legacyPrefix)
            ? substr($this->path, strlen($legacyPrefix))
            : $this->path;
    }

    public function publicUrl(): string
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('social');

        return $disk->url($this->storagePath());
    }
}
