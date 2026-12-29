<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'business_name',
    'contact_name',
    'phone',
    'email',
    'location',
    'estimated_monthly_qty',
    'products_interest',
    'message',
    'is_reviewed',
])]
class WholesaleInquiry extends Model
{
    protected function casts(): array
    {
        return [
            'is_reviewed' => 'boolean',
        ];
    }
}
