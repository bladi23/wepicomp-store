<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_PREPARING = 'preparing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id', 'order_number', 'status', 'subtotal', 'total', 'customer_name',
        'customer_email', 'customer_phone', 'delivery_address', 'notes', 'payment_method',
        'identification_type', 'identification_number', 'company', 'alternate_phone',
        'province', 'city', 'parish', 'address_line1', 'address_line2', 'address_reference',
        'recipient_name', 'delivery_method', 'carrier', 'shipping_cost', 'free_shipping',
        'promotion_code', 'payment_surcharge', 'payment_surcharge_rate', 'payment_status',
        'payment_reference', 'receipt_path', 'receipt_original_name', 'tracking_number',
        'shipping_status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'payment_surcharge' => 'decimal:2',
            'payment_surcharge_rate' => 'decimal:2',
            'free_shipping' => 'boolean',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pendiente',
            self::STATUS_CONFIRMED => 'Confirmado',
            self::STATUS_PREPARING => 'En preparación',
            self::STATUS_COMPLETED => 'Completado',
            self::STATUS_CANCELLED => 'Cancelado',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderMessage::class);
    }

    public function whatsappUrl(): string
    {
        $number = preg_replace('/\D+/', '', $this->customer_phone) ?: '';

        if (str_starts_with($number, '0')) {
            $number = '593'.substr($number, 1);
        }

        $text = urlencode("Hola {$this->customer_name}, te escribimos de WEPI COMP sobre el pedido {$this->order_number}.");

        return "https://wa.me/{$number}?text={$text}";
    }

    public static function paymentMethods(): array
    {
        return [
            'cash' => 'Efectivo',
            'bank_transfer' => 'Depósito o transferencia',
            'card_demo' => 'Tarjeta (demostración)',
            'paypal_sandbox' => 'PayPal Sandbox',
        ];
    }

    public static function paymentStatuses(): array
    {
        return [
            'pending' => 'Pendiente',
            'pending_review' => 'Comprobante por revisar',
            'approved' => 'Aprobado',
            'rejected' => 'Observado',
        ];
    }
}
