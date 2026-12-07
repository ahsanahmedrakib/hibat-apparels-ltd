<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('site.hero_slides') as $index => $slide) {
            HeroSlide::query()->updateOrCreate(
                ['sort_order' => $index],
                [
                    'eyebrow' => $slide['eyebrow'],
                    'title' => collect($slide['title_lines'])->pluck('text')->implode("\n"),
                    'image' => $slide['image'],
                    'is_active' => true,
                ],
            );
        }
    }
}
