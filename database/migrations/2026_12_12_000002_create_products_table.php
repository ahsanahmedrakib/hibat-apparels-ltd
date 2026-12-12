<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $this->copySubCategoriesToProducts();
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }

    private function copySubCategoriesToProducts(): void
    {
        foreach (DB::table('product_categories')->orderBy('id')->get() as $category) {
            $children = json_decode((string) ($category->children ?? '[]'), true);

            if (! is_array($children)) {
                continue;
            }

            foreach (array_values($children) as $index => $child) {
                if (! is_string($child) || trim($child) === '') {
                    continue;
                }

                $slug = Str::slug($category->slug.'-'.$child);

                if ($slug === '' || DB::table('products')->where('slug', $slug)->exists()) {
                    continue;
                }

                DB::table('products')->insert([
                    'product_category_id' => $category->id,
                    'slug' => $slug,
                    'name' => $child,
                    'description' => null,
                    'image' => $category->image,
                    'sort_order' => $index,
                    'is_active' => (bool) $category->is_active,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
