<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedTinyInteger('ram_slots')->nullable()->after('tipo_ram');
            $table->unsignedSmallInteger('ram_max_capacity_gb')->nullable()->after('ram_slots');
            $table->unsignedSmallInteger('ram_module_capacity_gb')->nullable()->after('ram_max_capacity_gb');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['ram_slots', 'ram_max_capacity_gb', 'ram_module_capacity_gb']);
        });
    }
};
