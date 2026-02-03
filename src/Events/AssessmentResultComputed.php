<?php

namespace Bamilawal\AssessmentModule\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssessmentResultComputed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $assessmentId,
        public readonly int $studentId,
        public readonly float $totalScore,
        public readonly ?string $grade
    ) {}
}
