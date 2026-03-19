<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceItem extends Pivot
{
    protected $table = 'serviceItems';

    protected $fillable = [
        'service_id',
        'product_id',
        'used_quantity',
        'subtotal',
    ];

    /**
     * The Service Item belongs to a Product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * The Service Item belongs to a Service.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}