<?php

namespace Bamilawal\AssessmentModule\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentResultResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'assessment_id' => $this->assessmentId,
            'student_id'    => $this->studentId,
            'total_score'   => $this->totalScore,
            'grade'         => $this->grade,
            'remark'        => $this->remark,
            'position'      => $this->position,
        ];
    }
}
