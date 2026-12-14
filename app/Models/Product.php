<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    public const LOW_STOCK = 5;

    protected $fillable = [
        'category_id', 'title', 'slug', 'brand', 'sku', 'description', 'specs', 'warranty',
        'price', 'old_price', 'stock', 'image_url', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'old_price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")
            ->orWhere('brand', 'like', "%{$term}%")
            ->orWhere('sku', 'like', "%{$term}%"));
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function availability(): array
    {
        if ($this->stock === 0) {
            return ['Rupture de stock', 'bg-red-100 text-red-700'];
        }
        if ($this->stock <= self::LOW_STOCK) {
            return ["Plus que {$this->stock} en stock", 'bg-amber-100 text-amber-800'];
        }

        return ['En stock', 'bg-emerald-100 text-emerald-700'];
    }

    public function discountPercent(): ?int
    {
        return $this->old_price && $this->old_price > $this->price
            ? (int) round(100 - $this->price * 100 / $this->old_price)
            : null;
    }

    /** Caractéristiques : une ligne « Clé : valeur » par caractéristique. */
    public function specList(): array
    {
        return collect(preg_split('/\r?\n/', (string) $this->specs))
            ->map(fn ($l) => trim($l))->filter()
            ->map(fn ($l) => str_contains($l, ':') ? array_map('trim', explode(':', $l, 2)) : [$l, ''])
            ->values()->all();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
