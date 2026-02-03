<?php

namespace Bamilawal\AssessmentModule\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssessmentScoreEntered
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $assessmentId,
        public readonly int $componentId,
        public readonly int $studentId,
        public readonly int $enteredBy
    ) {}
}
