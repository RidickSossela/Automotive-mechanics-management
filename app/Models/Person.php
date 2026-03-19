<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    use HasFactory;
    protected $table = 'persons';

    protected $fillable = [
        'nationalId',
        'firstName',
        'lastName',
    ];
    protected $casts = [
        'nationalId' => 'string',
    ];

    /**
     * Relationship 1:1 with User (Authentication details).
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /**
     * Relationship 1:1 with Contact (Contact details).
     */
    public function contact(): HasOne
    {
        return $this->hasOne(Contact::class);
    }

    /**
     * Relationship 1:1 with Employee (A Person can be an Employee).
     */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Relationship 1:1 with Customer (A Person can be a Customer).
     */
    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    public function getFullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }
}