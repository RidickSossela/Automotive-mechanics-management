<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = [
        'person_id',
        'company_id',
    ];

    protected $casts = [
        'person_id' => 'integer',
        'company_id' => 'integer',
    ];
    /**
     * Relationship 1:1 with Person.
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    /**
     * Relationship 1:1 with Company (If the customer is a business/legal entity).
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relationship 1:N with Vehicle (A customer owns many vehicles).
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'owner_id');
    }

    /**
     * Relationship 1:N with ServiceOrder (A customer can have many service orders).
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
    
    public function getIcon(): string
    {
        if ($this->company) {
            return '🏢';
        }
        return '👤';
    }

    public function getDisplayName(): string
    {
        if ($this->company) {
            return $this->company->name;
        } elseif ($this->person) {
            return $this->person->getFullName();
        }
        return 'Unknown Customer';
    }

    public function getNationalIdentifier(): ?string
    {
        if ($this->company) {
            return $this->company->nationalId;
        }
        if ($this->person) {
            return $this->person->nationalId;
        }
        return 'N/A';
    }
}