<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('formato')->nullable()->after('tipo_ram');
            $table->unsignedInteger('potencia_w')->nullable()->after('formato');
            $table->unsignedInteger('potencia_recomendada_w')->nullable()->after('potencia_w');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['formato', 'potencia_w', 'potencia_recomendada_w']);
        });
    }
};
