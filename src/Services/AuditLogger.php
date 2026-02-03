<?php

namespace Bamilawal\AssessmentModule\Services;

use Bamilawal\AssessmentModule\Models\AssessmentAuditLog;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    public static function log(
        string $action,
        string $auditableType,
        int $auditableId,
        array $oldValues = [],
        array $newValues = [],
        ?int $schoolId = null,
        ?int $actorId = null,
        ?string $actorType = null
    ): void {
        
        $resolver = config('assessment-module.audit.actor_resolver');

        $actor = is_callable($resolver) ? $resolver() : [];

        AssessmentAuditLog::create([
            'school_id'      => $schoolId,
            'action'         => $action,
            'auditable_type' => $auditableType,
            'auditable_id'   => $auditableId,
            'actor_id'       => $actorId,
            'actor_type'     => $actorType,
            'old_values'     => $oldValues ?: null,
            'new_values'     => $newValues ?: null,
            'ip_address'     => Request::ip(),
            'user_agent'     => Request::userAgent(),
            'occurred_at'    => now(),
        ]);

        
    }
}
