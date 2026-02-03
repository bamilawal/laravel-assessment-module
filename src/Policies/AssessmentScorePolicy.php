<?php

namespace Bamilawal\AssessmentModule\Policies;

use Bamilawal\AssessmentModule\Models\AssessmentScore;

class AssessmentScorePolicy
{
    public function enter($user): bool
    {
        return $user->can('assessment.score.enter');
    }

    public function update($user, AssessmentScore $score): bool
    {
        return $user->can('assessment.score.update')
            && $score->status !== 'moderated';
    }

    public function moderate($user, AssessmentScore $score): bool
    {
        return $user->can('assessment.score.moderate');
    }
}
