<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['badge', 'title', 'subtitle', 'image_url', 'cta_text', 'cta_url', 'secondary_cta_text', 'secondary_cta_url', 'theme', 'sort_order', 'is_active'])]
class Banner extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }
}
