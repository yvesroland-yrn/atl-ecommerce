<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    public const LOW_STOCK = 5;

    protected $hidden = ['image_data'];

    protected $fillable = [
        'category_id', 'supplier_id', 'purchase_price', 'alert_threshold', 'title', 'slug', 'brand', 'sku', 'description', 'specs', 'warranty',
        'price', 'old_price', 'stock', 'image_url', 'image_data', 'image_mime', 'is_featured', 'is_published', 'wholesale_price', 'wholesale_min_qty',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'old_price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'wholesale_price' => 'integer',
            'wholesale_min_qty' => 'integer',
            'purchase_price' => 'integer',
            'alert_threshold' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /** Produits à réapprovisionner : stock au niveau ou sous le seuil d'alerte. */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'alert_threshold');
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->alert_threshold;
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

    public function hasWholesalePrice(): bool
    {
        return $this->wholesale_price !== null && $this->wholesale_price > 0 && $this->wholesale_price < $this->price;
    }

    /** Prix unitaire appliqué : prix de gros pour un grossiste validé à partir de la quantité minimum, sinon prix public. */
    public function unitPriceFor(?User $user, int $quantity = 1): int
    {
        if ($user?->isWholesaler() && $this->hasWholesalePrice() && $quantity >= max(1, (int) $this->wholesale_min_qty)) {
            return (int) $this->wholesale_price;
        }

        return (int) $this->price;
    }

    /** Adresse de la photo : fichier téléversé (servi par l'application) en priorité, sinon l'URL saisie. */
    public function imageSrc(): ?string
    {
        if ($this->image_mime) {
            return route('media.product', ['product' => $this->getRouteKey(), 'v' => $this->updated_at?->timestamp]);
        }

        return $this->image_url;
    }
}
