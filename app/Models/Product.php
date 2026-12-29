<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'short_description',
    'description',
    'ingredients',
    'bsti_code',
    'image_url',
    'gallery',
    'is_featured',
    'is_wholesale_ready',
    'status',
    'sort_order',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_wholesale_ready' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderByDesc('is_default')->orderBy('retail_price');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(ProductVideo::class)->where('is_active', true)->orderBy('sort_order');
    }
}
