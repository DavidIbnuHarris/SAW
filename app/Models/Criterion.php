<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'weight' => 'float',
    ];

    public function importanceAnswers(): HasMany
    {
        return $this->hasMany(ImportanceAnswer::class);
    }

    public function ratingAnswers(): HasMany
    {
        return $this->hasMany(RatingAnswer::class);
    }
}