<?php

namespace Bamilawal\AssessmentModule\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentComponent extends Model
{
    protected $fillable = [
        'assessment_id',
        'title',
        'type',
        'max_score',
        'weight',
        'conduct_date',
        'is_compulsory',
        'allows_multiple_attempts',
    ];

    protected $casts = [
        'conduct_date' => 'date',
        'is_compulsory' => 'boolean',
        'allows_multiple_attempts' => 'boolean',
        'max_score' => 'float',
        'weight' => 'float',
    ];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(AssessmentScore::class);
    }
}
