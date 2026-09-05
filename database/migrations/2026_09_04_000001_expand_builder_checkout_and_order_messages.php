<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('incluye_cooler')->default(false)->after('potencia_recomendada_w');
            $table->string('cooler_incluido')->nullable()->after('incluye_cooler');
            $table->string('tipo_refrigeracion')->nullable()->after('cooler_incluido');
            $table->unsignedSmallInteger('tamano_radiador_mm')->nullable()->after('tipo_refrigeracion');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('identification_type', 20)->nullable()->after('customer_name');
            $table->string('identification_number', 20)->nullable()->after('identification_type');
            $table->string('company')->nullable()->after('identification_number');
            $table->string('alternate_phone', 30)->nullable()->after('customer_phone');
            $table->string('province')->nullable()->after('alternate_phone');
            $table->string('city')->nullable()->after('province');
            $table->string('parish')->nullable()->after('city');
            $table->string('address_line1')->nullable()->after('parish');
            $table->string('address_line2')->nullable()->after('address_line1');
            $table->string('address_reference')->nullable()->after('address_line2');
            $table->string('recipient_name')->nullable()->after('address_reference');
            $table->string('delivery_method', 30)->default('tramaco')->after('notes');
            $table->string('carrier')->nullable()->after('delivery_method');
            $table->decimal('shipping_cost', 10, 2)->default(0)->after('carrier');
            $table->boolean('free_shipping')->default(false)->after('shipping_cost');
            $table->string('promotion_code', 50)->nullable()->after('free_shipping');
            $table->decimal('payment_surcharge', 10, 2)->default(0)->after('promotion_code');
            $table->decimal('payment_surcharge_rate', 5, 2)->default(0)->after('payment_surcharge');
            $table->string('payment_status', 30)->default('pending')->after('payment_method');
            $table->string('payment_reference')->nullable()->after('payment_status');
            $table->string('receipt_path')->nullable()->after('payment_reference');
            $table->string('receipt_original_name')->nullable()->after('receipt_path');
            $table->string('tracking_number')->nullable()->after('receipt_original_name');
            $table->string('shipping_status', 30)->default('pending')->after('tracking_number');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('cash_unit_price', 10, 2)->nullable()->after('unit_price');
        });

        Schema::create('order_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->timestamp('customer_read_at')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_messages');

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('cash_unit_price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'identification_type', 'identification_number', 'company', 'alternate_phone',
                'province', 'city', 'parish', 'address_line1', 'address_line2',
                'address_reference', 'recipient_name', 'delivery_method', 'carrier',
                'shipping_cost', 'free_shipping', 'promotion_code', 'payment_surcharge',
                'payment_surcharge_rate', 'payment_status', 'payment_reference',
                'receipt_path', 'receipt_original_name', 'tracking_number', 'shipping_status',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['incluye_cooler', 'cooler_incluido', 'tipo_refrigeracion', 'tamano_radiador_mm']);
        });
    }
};
