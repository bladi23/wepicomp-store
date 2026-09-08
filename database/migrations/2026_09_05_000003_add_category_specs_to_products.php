<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('certificacion_fuente', 40)->nullable()->after('potencia_w');
            $table->string('modularidad_fuente', 30)->nullable()->after('certificacion_fuente');
            $table->unsignedInteger('capacidad_gb')->nullable()->after('ram_module_capacity_gb');
            $table->string('tipo_almacenamiento', 20)->nullable()->after('capacidad_gb');
            $table->string('interfaz', 60)->nullable()->after('tipo_almacenamiento');
            $table->unsignedInteger('frecuencia_mhz')->nullable()->after('interfaz');
            $table->unsignedSmallInteger('nucleos')->nullable()->after('frecuencia_mhz');
            $table->decimal('frecuencia_base_ghz', 5, 2)->nullable()->after('nucleos');
            $table->boolean('graficos_integrados')->nullable()->after('frecuencia_base_ghz');
            $table->unsignedSmallInteger('vram_gb')->nullable()->after('graficos_integrados');
            $table->decimal('pantalla_pulgadas', 5, 1)->nullable()->after('vram_gb');
            $table->string('resolucion', 40)->nullable()->after('pantalla_pulgadas');
            $table->unsignedSmallInteger('frecuencia_monitor_hz')->nullable()->after('resolucion');
            $table->text('especificaciones_adicionales')->nullable()->after('frecuencia_monitor_hz');
        });

        DB::table('products')->where('categoria', 'fuente-poder')->update([
            'certificacion_fuente' => 'Sin certificación',
            'modularidad_fuente' => 'No modular',
        ]);
        DB::table('products')->where('categoria', 'fuente-poder')
            ->where(fn ($query) => $query->where('nombre', 'like', '%Gold%')->orWhere('descripcion', 'like', '%Gold%'))
            ->update(['certificacion_fuente' => '80 PLUS Gold']);
        DB::table('products')->where('categoria', 'fuente-poder')
            ->where(fn ($query) => $query->where('nombre', 'like', '%Bronze%')->orWhere('descripcion', 'like', '%Bronze%'))
            ->update(['certificacion_fuente' => '80 PLUS Bronze']);
        DB::table('products')->where('categoria', 'fuente-poder')
            ->where(fn ($query) => $query->where('nombre', 'like', '%modular%')->orWhere('descripcion', 'like', '%modular%'))
            ->update(['modularidad_fuente' => 'Modular']);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'certificacion_fuente', 'modularidad_fuente', 'capacidad_gb',
                'tipo_almacenamiento', 'interfaz', 'frecuencia_mhz', 'nucleos',
                'frecuencia_base_ghz', 'graficos_integrados', 'vram_gb',
                'pantalla_pulgadas', 'resolucion', 'frecuencia_monitor_hz',
                'especificaciones_adicionales',
            ]);
        });
    }
};
