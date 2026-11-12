<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    protected $guarded = ['id'];

    public function ratingAnswers(): HasMany
    {
        return $this->hasMany(RatingAnswer::class);
    }

    public function calculationResults(): HasMany
    {
        return $this->hasMany(CalculationResult::class);
    }
}