<?php

namespace Bamilawal\AssessmentModule\Services;

use Bamilawal\AssessmentModule\Events\AssessmentResultComputed;
use Bamilawal\AssessmentModule\Models\Assessment;
use Bamilawal\AssessmentModule\Models\StudentResult;
use Bamilawal\AssessmentModule\Models\AssessmentScore;
use Bamilawal\AssessmentModule\Models\GradingPolicy;
use Illuminate\Support\Collection;
use RuntimeException;

class AssessmentCalculator
{
    protected Assessment $assessment;
    protected $student;
    protected ?GradingPolicy $gradingPolicy = null;

    public function __construct(Assessment $assessment)
    {
        $this->assessment = $assessment;
    }

    public static function for(Assessment $assessment): self
    {
        return new self($assessment);
    }

    public function student($student): self
    {
        $this->student = $student;
        return $this;
    }

    public function usingPolicy(GradingPolicy $policy): self
    {
        $this->gradingPolicy = $policy;
        return $this;
    }

    /* ==========================
     |  Main Entry Point
     |==========================*/

    public function compute(): StudentResult
    {
        if (! $this->student) {
            throw new RuntimeException('Student not set for assessment calculation.');
        }

        $components = $this->assessment->components()->with([
            'scores' => fn ($q) =>
                $q->where('student_id', $this->student->getKey())
        ])->get();

        $totalScore = $this->calculateTotal($components);

        [$grade, $remark] = $this->resolveGrade($totalScore);

        $result = StudentResult::updateOrCreate(
            [
                'assessment_id' => $this->assessment->id,
                'student_id'    => $this->student->getKey(),
            ],
            [
                'total_score' => round($totalScore, 2),
                'grade'       => $grade,
                'remarks'     => $remark,
            ]
        );

        event(new AssessmentResultComputed(
            $this->assessment->id,
            $this->student->getKey(),
            $totalScore,
            $grade
        ));

        return $result;
    }

    /* ==========================
     |  Calculation Logic
     |==========================*/

    protected function calculateTotal(Collection $components): float
    {
        $total = 0;

        foreach ($components as $component) {
            /** @var AssessmentScore|null $score */
            $score = $component->scores->first();

            if (! $score || $score->score_obtained === null) {
                if ($component->is_compulsory) {
                    continue; // treat as zero
                }
                continue;
            }

            $normalized = ($score->score_obtained / $component->max_score) * 100;
            $weighted   = ($normalized * $component->weight) / 100;

            $total += $weighted;
        }

        return min($total, 100);
    }

    /* ==========================
     |  Grade Resolution
     |==========================*/

    protected function resolveGrade(float $totalScore): array
    {
        $policy = $this->gradingPolicy
            ?? $this->resolveDefaultPolicy();

        $scale = $policy->scale->grades;

        foreach ($scale as $grade => $minScore) {
            if ($totalScore >= $minScore) {
                return [$grade, $this->remarkFor($grade)];
            }
        }

        return [null, null];
    }

    protected function resolveDefaultPolicy(): GradingPolicy
    {
        $policy = GradingPolicy::where('school_id', $this->assessment->school_id)
            ->first();

        if (! $policy) {
            throw new RuntimeException('No grading policy found for school.');
        }

        return $policy;
    }

    protected function remarkFor(string $grade): string
    {
        return match ($grade) {
            'A' => 'Excellent',
            'B' => 'Very Good',
            'C' => 'Good',
            'D' => 'Fair',
            'F' => 'Fail',
            default => '',
        };
    }
}
