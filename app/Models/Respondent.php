<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Respondent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'identifier',
        'program_study',
        'semester',
        'current_provider',
        'source',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function importanceAnswers(): HasMany
    {
        return $this->hasMany(ImportanceAnswer::class);
    }

    public function ratingAnswers(): HasMany
    {
        return $this->hasMany(RatingAnswer::class);
    }
}