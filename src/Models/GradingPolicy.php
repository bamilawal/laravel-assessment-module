<?php

namespace Bamilawal\AssessmentModule\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingPolicy extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'components',
        'grading_scale_id',
    ];

    protected $casts = [
        'components' => 'array', // {"exam":60,"test":20,"assignment":20}
    ];

    public function scale(): BelongsTo
    {
        return $this->belongsTo(GradingScale::class, 'grading_scale_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
