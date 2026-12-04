<?php

namespace Database\Seeders;

use App\Enums\SocialCategory;
use App\Models\SocialImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SocialImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SocialCategory::cases() as $category) {
            if (SocialImage::query()->where('category', $category->value)->exists()) {
                continue;
            }

            $sourcePath = public_path($category->placeholderImage());
            $imageContents = file_get_contents($sourcePath);

            if ($imageContents === false) {
                throw new RuntimeException('Unable to read the starter image for '.$category->label().'.');
            }

            $path = 'social/'.$category->value.'/'.basename($sourcePath);

            if (! Storage::disk('public')->put($path, $imageContents)) {
                throw new RuntimeException('Unable to store the starter image for '.$category->label().'.');
            }

            SocialImage::query()->create([
                'category' => $category,
                'path' => $path,
            ]);
        }
    }
}
