<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'title',
    'description',
    'applies_to',
    'discount_type',
    'discount_value',
    'min_order_amount',
    'max_discount',
    'expires_at',
    'is_featured',
    'is_active',
])]
class Coupon extends Model
{
    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'min_order_amount' => 'float',
            'max_discount' => 'float',
            'expires_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function calculateDiscount(float $subtotal, string $orderType = 'b2c'): array
    {
        if (! $this->is_active) {
            return ['valid' => false, 'message' => 'এই কুপন কোডটি বর্তমানে বন্ধ আছে।', 'amount' => 0];
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return ['valid' => false, 'message' => 'এই কুপন কোডটির মেয়াদ শেষ হয়ে গেছে।', 'amount' => 0];
        }

        if ($this->applies_to !== 'all' && $this->applies_to !== $orderType) {
            $label = strtoupper($this->applies_to);
            return ['valid' => false, 'message' => "এই কুপনটি শুধুমাত্র {$label} অর্ডারের জন্য প্রযোজ্য।", 'amount' => 0];
        }

        if ($subtotal < $this->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'এই কুপনের জন্য ন্যূনতম ৳'.number_format($this->min_order_amount, 0).' টাকার অর্ডার প্রয়োজন।',
                'amount' => 0,
            ];
        }

        $discount = $this->discount_type === 'percent'
            ? ($subtotal * ($this->discount_value / 100))
            : $this->discount_value;

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        $discount = round(min($discount, $subtotal), 2);

        return ['valid' => true, 'message' => 'কুপন কোড সফলভাবে প্রয়োগ হয়েছে!', 'amount' => $discount];
    }
}
