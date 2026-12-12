<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products') || Schema::hasTable('product_categories')) {
            return;
        }

        Schema::rename('products', 'product_categories');

        Schema::table('product_categories', function (Blueprint $table): void {
            $table->dropUnique('products_slug_unique');
            $table->dropIndex('products_is_active_sort_order_index');
            $table->unique('slug');
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('product_categories') || Schema::hasTable('products')) {
            return;
        }

        Schema::table('product_categories', function (Blueprint $table): void {
            $table->dropUnique('product_categories_slug_unique');
            $table->dropIndex('product_categories_is_active_sort_order_index');
            $table->unique('slug', 'products_slug_unique');
            $table->index(['is_active', 'sort_order'], 'products_is_active_sort_order_index');
        });

        Schema::rename('product_categories', 'products');
    }
};
