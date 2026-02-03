<?php

namespace Bamilawal\AssessmentModule\Policies;

use Bamilawal\AssessmentModule\Models\Assessment;
use Bamilawal\AssessmentModule\Support\AssessmentAbilities;

class AssessmentPolicy
{
    public function create($user): bool
    {
        return $user->can(AssessmentAbilities::CREATE_ASSESSMENT);
    }

    public function update($user, Assessment $assessment): bool
    {
        if ($assessment->status === 'locked') {
            return false;
        }

        return $user->can(AssessmentAbilities::UPDATE_ASSESSMENT);
    }

    public function delete($user, Assessment $assessment): bool
    {
        return $user->can(AssessmentAbilities::DELETE_ASSESSMENT);
    }

    public function publish($user, Assessment $assessment): bool
    {
        return $user->can(AssessmentAbilities::PUBLISH_RESULT)
            && $assessment->status === 'locked';
    }

    public function lock($user, Assessment $assessment): bool
    {
        return $user->can(AssessmentAbilities::LOCK_RESULT)
            && $assessment->status !== 'published';
    }
}
