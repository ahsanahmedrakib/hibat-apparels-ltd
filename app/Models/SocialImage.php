<?php

namespace App\Models;

use App\Enums\SocialCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
