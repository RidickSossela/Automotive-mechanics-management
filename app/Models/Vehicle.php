<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'owner_id',
        'plate',
        'brand',
        'model',
        'color',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];
    /**
     * Relationship N:1 with Customer (A vehicle belongs to one customer).
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'owner_id');
    }

    /**
     * Relationship 1:N with ServiceOrder (A vehicle can have many service orders over time).
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class, 'vehicle_id');
    }
}