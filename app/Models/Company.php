<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Company extends Model
{
    protected $fillable = [
        'nationalId',
        'name',
    ];

    protected $casts = [
        'nationalId' => 'string',
    ];

    /**
     * Relationship 1:1 with Customer (A company can be associated with many customers).
     */
    public function customers(): HasOne
    {
        return $this->hasOne(Customer::class);
    }
}