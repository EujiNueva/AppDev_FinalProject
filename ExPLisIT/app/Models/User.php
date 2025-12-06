<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'admin_id');
    }

    public function group(): HasOne
    {
        return $this->hasOne(Group::class, 'admin_id');
    }

    public function boarder(): HasOne
    {
        return $this->hasOne(Boarder::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'paid_by');
    }

    public function transactionsFrom(): HasMany
    {
        return $this->hasMany(Transaction::class, 'from_user_id');
    }

    public function transactionsTo(): HasMany
    {
        return $this->hasMany(Transaction::class, 'to_user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBoarder(): bool
    {
        return $this->role === 'boarder';
    }

    /**
     * Get the group associated with the user.
     */
    public function getGroup(): ?Group
    {
        if ($this->isAdmin()) {
            return $this->group;
        } elseif ($this->isBoarder()) {
            return $this->boarder->group ?? null;
        }
        return null;
    }
}
