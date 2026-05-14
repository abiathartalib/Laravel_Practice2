<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'rice_menu_id',
        'quantity',
        'total_cost',
        'status',
    ];

    public function riceMenu(): BelongsTo
    {
        return $this->belongsTo(RiceMenu::class, 'rice_menu_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
