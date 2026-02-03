<?php

namespace Bamilawal\AssessmentModule\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssessmentRanked
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $assessmentId,
        public readonly string $strategy
    ) {}
}
