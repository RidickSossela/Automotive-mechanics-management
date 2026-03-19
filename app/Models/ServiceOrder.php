<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceOrder extends Model
{
    use HasFactory;
    protected $table = 'service_orders';

    protected $fillable = [
        'code',
        'observation',
        'scheduledDate',
        'getReadyDate',
        'checkoutDate',
        'status',
        'value',
        'discount',
        'customer_id',
        'vehicle_id',
        'employee_id',
    ];

    protected $casts = [
        'scheduledDate' => 'date',
        'getReadyDate' => 'date',
        'checkoutDate' => 'date',
        'value' => 'integer',
        'discount' => 'integer',
    ];
    /**
     * Relationship N:1 with Customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relationship N:1 with Vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Relationship N:1 with Employee
     */
    public function employees(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Relationship 1:N with ServiceItem
     */
    public function serviceItems(): HasMany
    {
        return $this->hasMany(Service::class, 'service_order_id');
    }

    /**
     * The Service uses many Products.
     */
    public function products(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'service_items')
                    ->using(ServiceItem::class)
                    ->withPivot('used_quantity', 'subtotal');
    }
}