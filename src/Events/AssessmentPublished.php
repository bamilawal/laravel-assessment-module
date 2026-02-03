<?php

namespace Bamilawal\AssessmentModule\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssessmentPublished
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int $assessmentId,
        public readonly int $publishedBy
    ) {}
}
