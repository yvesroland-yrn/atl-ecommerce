<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequest extends Model
{
    public const STATUSES = [
        'nouveau' => ['Nouveau', 'bg-amber-100 text-amber-800'],
        'en_cours' => ['En cours', 'bg-sky-100 text-sky-800'],
        'envoye' => ['Devis envoyé', 'bg-indigo-100 text-indigo-800'],
        'accepte' => ['Accepté', 'bg-emerald-100 text-emerald-700'],
        'refuse' => ['Sans suite', 'bg-slate-200 text-slate-600'],
    ];

    protected $fillable = [
        'number', 'user_id', 'product_id', 'project_id', 'name', 'company', 'phone', 'email',
        'city', 'subject', 'message', 'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusClass(): string
    {
        return self::STATUSES[$this->status][1] ?? 'bg-slate-100 text-slate-700';
    }

    public static function nextNumber(): string
    {
        $prefix = 'DEV-'.now()->format('Ymd').'-';
        $last = static::where('number', 'like', $prefix.'%')->orderByDesc('number')->value('number');

        return $prefix.str_pad((string) ($last ? ((int) substr($last, -4)) + 1 : 1), 4, '0', STR_PAD_LEFT);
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
