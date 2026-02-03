<?php

namespace Bamilawal\AssessmentModule\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradingScale extends Model
{
    protected $fillable = [
        'name',
        'grades',
    ];

    protected $casts = [
        'grades' => 'array', // {"A":90,"B":80,"C":70,"D":60,"F":0}
    ];

    public function policies(): HasMany
    {
        return $this->hasMany(GradingPolicy::class);
    }
}
