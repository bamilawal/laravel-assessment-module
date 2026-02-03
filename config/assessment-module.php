<?php

return [

    'models' => [

        'school' => '',

        'student' => '',

        'user' => '',

        'class' => '',

        'subject' => '',

        'academic_session' => '',
    ],

    'permissions' => [

        'assessment.create' => ['admin', 'teacher'],
        'assessment.update' => ['admin', 'teacher'],
        'assessment.delete' => ['admin'],

        'assessment.components.manage' => ['admin', 'teacher'],

        'assessment.score.enter' => ['teacher'],
        'assessment.score.update' => ['teacher'],
        'assessment.score.moderate' => ['admin'],

        'assessment.result.compute' => ['admin'],
        'assessment.result.rank' => ['admin'],

        'assessment.result.publish' => ['admin'],
        'assessment.result.lock' => ['admin'],
    ],

    'audit' => [
    'actor_resolver' => fn () => [
        'id'   => auth()->id(),
        'type' => auth()->check() ? 'user' : 'system',
    ],
],

];
