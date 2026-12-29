<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'product_id',
    'weight_label',
    'sku',
    'retail_price',
    'sale_price',
    'wholesale_price',
    'min_wholesale_qty',
    'stock',
    'is_default',
])]
class ProductVariant extends Model
{
    protected function casts(): array
    {
        return [
            'retail_price' => 'float',
            'sale_price' => 'float',
            'wholesale_price' => 'float',
            'min_wholesale_qty' => 'integer',
            'stock' => 'integer',
            'is_default' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
