<?php

namespace Bamilawal\AssessmentModule\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentComponentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'type'       => $this->type,
            'max_score'  => $this->max_score,
            'weight'     => $this->weight,
            'date'       => optional($this->conduct_date)->toDateString(),
        ];
    }
}
