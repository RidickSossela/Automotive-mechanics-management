<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'unitPrice',
        'stock',
    ];

    /**
     * A Product can be used in many Service Items.
     */
    public function serviceItems(): HasMany
    {
        return $this->hasMany(ServiceItem::class);
    }

    /**
     * A Product can belong to many Services through Service Items.
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'service_items')
                    ->using(ServiceItem::class)
                    ->withPivot(['used_quantity', 'subtotal']);
    }
}