<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'category',
    'summary',
    'description',
    'client',
    'year',
    'tech_stack',
    'image_url',
    'live_url',
    'repo_url',
    'featured',
    'status',
    'sort_order',
])]
class Project extends Model
{
    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
            'featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
