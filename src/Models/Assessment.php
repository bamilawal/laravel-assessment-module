<?php

namespace Bamilawal\AssessmentModule\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    protected $table = 'assessments';

    protected $fillable = [
        'school_id',
        'academic_session_id',
        'class_id',
        'subject_id',
        'title',
        'term',
        'status',
    ];

    /* =====================
     |  Relationships
     |=====================*/

    public function components(): HasMany
    {
        return $this->hasMany(AssessmentComponent::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(StudentResult::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(
            config('assessment-module.models.school'),
            'school_id'
        );
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(
            config('assessment-module.models.academic_session'),
            'academic_session_id'
        );
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(
            config('assessment-module.models.class'),
            'class_id'
        );
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(
            config('assessment-module.models.subject'),
            'subject_id'
        );
    }
}
