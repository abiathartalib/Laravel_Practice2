<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class RiceMenu extends Model
{
    protected $table = 'rice_menus';

    protected $fillable = [
        'name',
        'price_per_kg',
        'stock',
        'description',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'rice_menu_id');
    }
}
