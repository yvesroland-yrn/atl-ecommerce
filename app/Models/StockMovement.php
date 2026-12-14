<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const TYPES = [
        'entree' => 'Entrée',
        'sortie' => 'Sortie',
        'commande' => 'Commande en ligne',
        'vente' => 'Vente au comptoir',
        'annulation' => 'Annulation',
        'ajustement' => 'Ajustement',
    ];

    public const EXIT_REASONS = ['Perte', 'Casse', 'Retour fournisseur', 'Usage interne', 'Don', 'Transfert vers une boutique'];

    protected $fillable = [
        'product_id', 'user_id', 'supplier_id', 'sale_id', 'order_id', 'type', 'quantity', 'stock_after', 'unit_price', 'reason',
    ];

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function typeClasses(): string
    {
        return match ($this->type) {
            'entree', 'annulation' => 'bg-emerald-100 text-emerald-700',
            'commande' => 'bg-brand-100 text-brand-800',
            'vente' => 'bg-amber-100 text-amber-800',
            'sortie' => 'bg-red-100 text-red-700',
            default => 'bg-slate-200 text-slate-700',
        };
    }
}
