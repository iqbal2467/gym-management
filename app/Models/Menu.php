<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'icon',
        'route',
        'parent_id',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /** Relasi ke menu induk */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /** Relasi ke menu anak (submenu), terurut berdasarkan sort_order */
    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order');
    }

    /** Relasi ke roles yang bisa mengakses menu ini */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_menus');
    }

    /** Scope: hanya menu utama (tanpa parent) */
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    /** Scope: hanya menu yang aktif */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Cek apakah route menu ini sedang aktif */
    public function isActive(): bool
    {
        if (!$this->route) {
            return false;
        }
        try {
            return request()->routeIs($this->route . '*');
        } catch (\Exception $e) {
            return false;
        }
    }
}
