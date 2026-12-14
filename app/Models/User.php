<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'account_type', 'company', 'wholesale_status'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /** Grossiste dont le compte a été validé par un administrateur : il voit et paie les prix de gros. */
    public function isWholesaler(): bool
    {
        return $this->account_type === 'grossiste' && $this->wholesale_status === 'valide';
    }

    public function isPendingWholesaler(): bool
    {
        return $this->account_type === 'grossiste' && $this->wholesale_status === 'en_attente';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
