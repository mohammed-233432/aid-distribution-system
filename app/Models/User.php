<?php

namespace App\Models;

use App\Support\PermissionRegistry;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'role', 'is_active', 'permission_overrides',
    'last_login_at', 'deactivated_at', 'deactivated_by',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'role' => 'Distributor',
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'permission_overrides' => 'array',
            'last_login_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function stockCounts(): HasMany
    {
        return $this->hasMany(StockCount::class, 'created_by');
    }

    public function deactivatedBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'deactivated_by');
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

    public function hasPermission(string $permission): bool
    {
        if (! $this->is_active || ! array_key_exists($permission, PermissionRegistry::all())) {
            return false;
        }

        return PermissionRegistry::resolved($this->role, $this->permission_overrides)[$permission];
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function effectivePermissions(): array
    {
        return PermissionRegistry::resolved($this->role, $this->permission_overrides);
    }

    public function permissionKeys(): array
    {
        return array_keys(array_filter($this->effectivePermissions()));
    }

    public function permissionCount(): int
    {
        return count($this->permissionKeys());
    }

    public function usesCustomPermissions(): bool
    {
        return ! empty($this->permission_overrides);
    }

    public function homeRouteName(): string
    {
        $routes = [
            'dashboard.view' => 'dashboard',
            'distributions.create' => 'distributions.create',
            'distributions.view' => 'distributions.index',
            'families.view' => 'families.index',
            'inventories.view' => 'inventories.index',
            'warehouses.view' => 'warehouses.index',
            'reports.view' => 'reports.index',
            'users.view' => 'users.index',
        ];

        foreach ($routes as $permission => $route) {
            if ($this->hasPermission($permission)) {
                return $route;
            }
        }

        return 'dashboard';
    }

    public function canManageInventory(): bool
    {
        return $this->hasAnyPermission(['inventories.create', 'inventories.update', 'inventories.delete']);
    }

    public function canApproveStockCounts(): bool
    {
        return $this->hasPermission('stock_counts.approve');
    }

    public function canManageFamilies(): bool
    {
        return $this->hasAnyPermission(['families.create', 'families.update', 'families.delete']);
    }

    public function canCancelDistribution(): bool
    {
        return $this->hasPermission('distributions.cancel');
    }

    public function canViewOrganizations(): bool
    {
        return $this->hasPermission('organizations.view');
    }

    public function canManageOrganizations(): bool
    {
        return $this->hasAnyPermission(['organizations.create', 'organizations.update', 'organizations.archive']);
    }

    public function canManageDonations(): bool
    {
        return $this->hasAnyPermission(['donations.create', 'donations.update', 'donations.receive']);
    }

    public function canViewCampaigns(): bool
    {
        return $this->hasPermission('campaigns.view');
    }

    public function canManageCampaigns(): bool
    {
        return $this->hasAnyPermission(['campaigns.create', 'campaigns.update', 'campaigns.archive']);
    }

    public function roleLabel(): string
    {
        return PermissionRegistry::roles()[$this->role]['label'] ?? $this->role;
    }

    public function roleDescription(): string
    {
        return PermissionRegistry::roles()[$this->role]['description'] ?? '';
    }
}
