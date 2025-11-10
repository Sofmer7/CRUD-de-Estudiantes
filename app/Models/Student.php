<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Necesario para la relación

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'semestre',
        'career_id',
    ];

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }
}
