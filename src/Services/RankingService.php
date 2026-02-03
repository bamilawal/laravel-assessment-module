<?php

namespace Bamilawal\AssessmentModule\Services;

use Bamilawal\AssessmentModule\Events\AssessmentRanked;
use Bamilawal\AssessmentModule\Models\Assessment;
use Bamilawal\AssessmentModule\Models\StudentResult;
use Illuminate\Support\Collection;

class RankingService
{
    protected Assessment $assessment;
    protected string $strategy = 'dense'; // dense | competition | ordinal

    public function __construct(Assessment $assessment)
    {
        $this->assessment = $assessment;
    }

    public static function for(Assessment $assessment): self
    {
        return new self($assessment);
    }

    public function usingStrategy(string $strategy): self
    {
        $this->strategy = $strategy;
        return $this;
    }

    /* ==========================
     |  Main Entry
     |==========================*/

    public function rank(): Collection
    {
        $results = StudentResult::where('assessment_id', $this->assessment->id)
            ->orderByDesc('total_score')
            ->get();

        return match ($this->strategy) {
            'competition' => $this->competitionRanking($results),
            'ordinal'     => $this->ordinalRanking($results),
            default       => $this->denseRanking($results),
        };
    }

    /* ==========================
     |  Ranking Algorithms
     |==========================*/

    protected function denseRanking(Collection $results): Collection
    {
        $rank = 0;
        $lastScore = null;

        foreach ($results as $index => $result) {
            if ($lastScore === null || $result->total_score < $lastScore) {
                $rank++;
            }

            $result->position = $rank;
            $result->save();

            $lastScore = $result->total_score;
        }

        event(new AssessmentRanked(
            $this->assessment->id,
            $this->strategy
        ));

        return $results;
    }

    protected function competitionRanking(Collection $results): Collection
    {
        $rank = 1;
        $lastScore = null;
        $skipped = 0;

        foreach ($results as $index => $result) {
            if ($lastScore !== null && $result->total_score < $lastScore) {
                $rank += $skipped + 1;
                $skipped = 0;
            }

            $result->position = $rank;
            $result->save();

            $skipped++;
            $lastScore = $result->total_score;
        }

        event(new AssessmentRanked(
            $this->assessment->id,
            $this->strategy
        ));

        return $results;
    }

    protected function ordinalRanking(Collection $results): Collection
    {
        foreach ($results as $index => $result) {
            $result->position = $index + 1;
            $result->save();
        }

        event(new AssessmentRanked(
            $this->assessment->id,
            $this->strategy
        ));

        return $results;
    }
}
