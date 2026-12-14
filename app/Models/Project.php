<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'sector', 'client', 'location', 'completed_on', 'summary', 'description',
        'image_url', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'completed_on' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(QuoteRequest::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
