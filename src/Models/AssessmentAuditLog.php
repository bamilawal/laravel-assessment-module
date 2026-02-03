<?php

namespace Bamilawal\AssessmentModule\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAuditLog extends Model
{
    protected $fillable = [
        'school_id',
        'action',
        'auditable_type',
        'auditable_id',
        'actor_id',
        'actor_type',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'occurred_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'occurred_at' => 'datetime',
    ];
}
