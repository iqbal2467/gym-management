<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'description',
        'quantity',
        'condition',
        'purchase_date',
        'purchase_price',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date'  => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }
}
