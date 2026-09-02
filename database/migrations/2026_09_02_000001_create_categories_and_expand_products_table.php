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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->string('sku')->nullable()->unique()->after('category_id');
            $table->text('descripcion')->nullable()->after('nombre');
            $table->string('imagen_path')->nullable()->after('imagen_url');
            $table->boolean('activo')->default(true)->after('imagen_path');
        });

        $legacyCategories = DB::table('products')->whereNotNull('categoria')->distinct()->pluck('categoria');

        foreach ($legacyCategories as $legacyCategory) {
            $name = Str::of($legacyCategory)->replace('_', ' ')->title()->toString();
            $categoryId = DB::table('categories')->insertGetId([
                'name' => $name,
                'slug' => Str::slug($legacyCategory),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('products')->where('categoria', $legacyCategory)->update(['category_id' => $categoryId]);
        }

        DB::table('products')->orderBy('id')->each(function (object $product): void {
            DB::table('products')->where('id', $product->id)->update([
                'sku' => 'WEP-'.str_pad((string) $product->id, 5, '0', STR_PAD_LEFT),
                'imagen_url' => null,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropUnique(['sku']);
            $table->dropColumn(['sku', 'descripcion', 'imagen_path', 'activo']);
        });

        Schema::dropIfExists('categories');
    }
};
