<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'description',
        'startDateTime',
        'endDateTime',
        'status',
        'value',
        'discount',
        'service_order_id',
    ];

    protected $casts = [
        'startDateTime' => 'datetime',
        'endDateTime' => 'datetime',
        'value' => 'integer',
        'discount' => 'integer',
    ];

    /**
     * A Service can have many Service Items.
     */
    public function serviceItems(): HasMany
    {
        return $this->hasMany(ServiceItem::class);
    }

    /**
     * A Service belongs to a Service Order.
     */
    public function serviceOrder(): BelongsTo
    {
        return $this->belongsTo(ServiceOrder::class);
    }
}