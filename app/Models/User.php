<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function isManager(): bool
    {
        return $this->role === 'Manager';
    }

    public function isStorekeeper(): bool
    {
        return $this->role === 'Storekeeper';
    }

    public function isDistributor(): bool
    {
        return $this->role === 'Distributor';
    }

    public function canManageInventory(): bool
    {
        return $this->isManager() || $this->isStorekeeper();
    }

    public function canManageFamilies(): bool
    {
        return $this->isManager() || $this->isStorekeeper();
    }

    public function canCancelDistribution(): bool
    {
        return $this->isManager() || $this->isStorekeeper();
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'Manager' => 'مدير',
            'Storekeeper' => 'أمين مخزن',
            'Distributor' => 'موزّع',
            default => $this->role,
        };
    }
}
