<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_number',
    'order_type',
    'customer_name',
    'company_name',
    'phone',
    'email',
    'address',
    'delivery_zone',
    'delivery_charge',
    'subtotal',
    'discount_amount',
    'coupon_code',
    'total',
    'payment_method_code',
    'payment_method_name',
    'payment_type',
    'sender_number',
    'trx_id',
    'payment_status',
    'order_status',
    'notes',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'delivery_charge' => 'float',
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'total' => 'float',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
