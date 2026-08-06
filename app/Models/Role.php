<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'color',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /** Relasi ke users yang memiliki role ini */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    /** Relasi ke menus yang bisa diakses role ini */
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'role_menus');
    }

    /** Ambil menu root (tanpa parent) yang diakses role ini, urut sort_order */
    public function rootMenus()
    {
        return $this->menus()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->with(['children' => function ($q) {
                $q->whereHas('roles', fn($r) => $r->where('roles.id', $this->id))
                  ->orderBy('sort_order');
            }]);
    }
}
