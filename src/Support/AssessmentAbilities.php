<?php

namespace Bamilawal\AssessmentModule\Support;

class AssessmentAbilities
{
    public const CREATE_ASSESSMENT   = 'assessment.create';
    public const UPDATE_ASSESSMENT   = 'assessment.update';
    public const DELETE_ASSESSMENT   = 'assessment.delete';

    public const MANAGE_COMPONENTS   = 'assessment.components.manage';

    public const ENTER_SCORE         = 'assessment.score.enter';
    public const UPDATE_SCORE        = 'assessment.score.update';
    public const MODERATE_SCORE      = 'assessment.score.moderate';

    public const COMPUTE_RESULT      = 'assessment.result.compute';
    public const RANK_RESULT         = 'assessment.result.rank';

    public const PUBLISH_RESULT      = 'assessment.result.publish';
    public const LOCK_RESULT         = 'assessment.result.lock';
}
