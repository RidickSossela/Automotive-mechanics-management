<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = [
        'person_id',
        'email',
        'phoneNumber',
    ];

    protected $casts = [
        'person_id' => 'integer',
    ];
    /**
     * Relationship N:1 with Person.
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}