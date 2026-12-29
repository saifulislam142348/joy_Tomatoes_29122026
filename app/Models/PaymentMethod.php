<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'code',
    'type',
    'account_number',
    'account_type',
    'instructions',
    'accent_color',
    'api_config',
    'is_active',
    'sort_order',
])]
#[Hidden(['api_config'])]
class PaymentMethod extends Model
{
    protected function casts(): array
    {
        return [
            'api_config' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
