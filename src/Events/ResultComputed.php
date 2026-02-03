<?php

namespace Bamilawal\AssessmentModule\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ResultComputed
{
    public function __construct(
        public int $assessmentId,
        public int $studentId,
        public float $totalScore,
        public ?int $schoolId
    ) {}
}