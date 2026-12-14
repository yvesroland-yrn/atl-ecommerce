<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'en_attente' => ['En attente', 'bg-amber-100 text-amber-800'],
        'confirmee' => ['Confirmée', 'bg-sky-100 text-sky-800'],
        'expediee' => ['Expédiée', 'bg-indigo-100 text-indigo-800'],
        'livree' => ['Livrée', 'bg-emerald-100 text-emerald-700'],
        'annulee' => ['Annulée', 'bg-red-100 text-red-700'],
    ];

    public const DELIVERY = [
        'livraison' => 'Livraison à domicile',
        'retrait' => 'Retrait en boutique',
    ];

    protected $fillable = [
        'number', 'user_id', 'status', 'delivery_method', 'customer_name', 'phone', 'address', 'city',
        'subtotal', 'shipping_fee', 'total', 'payment_method', 'notes', 'is_wholesale',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusClass(): string
    {
        return self::STATUSES[$this->status][1] ?? 'bg-slate-100 text-slate-700';
    }

    public function deliveryLabel(): string
    {
        return self::DELIVERY[$this->delivery_method] ?? $this->delivery_method;
    }

    public function isCancellable(): bool
    {
        return $this->status === 'en_attente';
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /** Téléphone toujours enregistré au même format (+225 07 00 00 00 00). */
    protected function phone(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            set: fn (?string $value) => $value === null || trim($value) === '' ? null : \App\Support\Phone::format($value),
        );
    }

    public function phoneTel(): string
    {
        return \App\Support\Phone::tel($this->phone);
    }

    public function phoneWhatsapp(?string $text = null): string
    {
        return \App\Support\Phone::whatsapp($this->phone, $text);
    }
}
