<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand', 80)->nullable()->index()->after('sku');
            $table->decimal('discount_percent', 5, 2)->default(0)->after('precio');
            $table->dateTime('promotion_starts_at')->nullable()->after('discount_percent');
            $table->dateTime('promotion_ends_at')->nullable()->after('promotion_starts_at');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['brand']);
            $table->dropColumn(['brand', 'discount_percent', 'promotion_starts_at', 'promotion_ends_at']);
        });
    }
};
