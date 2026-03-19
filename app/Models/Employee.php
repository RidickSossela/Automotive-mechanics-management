<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'role',
    ];

    protected $casts = [
        'person_id' => 'integer',
    ];
    /**
     * Relationship 1:1 with Person.
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function getName(): string
    {
        return $this->person->getFullName();
    }

}