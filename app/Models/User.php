<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'is_active',
        'branch_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** Semua role yang dimiliki user ini (many-to-many) */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withTimestamps();
    }

    // ─── Role Helpers ────────────────────────────────────────────────────────

    /** Cek apakah user memiliki role tertentu (berdasarkan slug) */
    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    }

    /** Ambil role yang sedang aktif dari session */
    public function activeRole(): ?Role
    {
        $activeRoleId = session('active_role_id');
        if ($activeRoleId) {
            return $this->roles->firstWhere('id', $activeRoleId);
        }
        // Default: ambil role pertama berdasarkan sort_order
        return $this->roles->sortBy('sort_order')->first();
    }

    /** Ambil semua menu yang bisa diakses oleh role aktif user */
    public function accessibleMenus()
    {
        $role = $this->activeRole();
        if (!$role) {
            return collect();
        }

        return Menu::whereHas('roles', fn($q) => $q->where('roles.id', $role->id))
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['children' => function ($q) use ($role) {
                $q->whereHas('roles', fn($r) => $r->where('roles.id', $role->id))
                  ->where('is_active', true)
                  ->orderBy('sort_order');
            }])
            ->get();
    }

    /** Cek apakah route tertentu bisa diakses oleh role aktif user */
    public function canAccessRoute(string $routeName): bool
    {
        $role = $this->activeRole();
        if (!$role) {
            return false;
        }

        return Menu::whereHas('roles', fn($q) => $q->where('roles.id', $role->id))
            ->where('route', $routeName)
            ->exists();
    }
}
