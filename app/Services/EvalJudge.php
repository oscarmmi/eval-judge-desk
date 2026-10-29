<?php

namespace App\Services;

use App\Models\EvalCase;
use App\Models\JudgeRun;
use App\Services\Llm\LlmClient;
use Illuminate\Support\Facades\Log;
use Throwable;

class EvalJudge
{
    public function __construct(
        private readonly OverlapScorer $scorer,
        private readonly LlmClient $llmClient,
    ) {}

    public function run(EvalCase $case, string $draftA, string $draftB): JudgeRun
    {
        $overlapA = $this->scorer->score($case->gold, $draftA);
        $overlapB = $this->scorer->score($case->gold, $draftB);
        $winner = $overlapA >= $overlapB ? 'A' : 'B';
        $method = 'overlap';
        $reasoning = null;

        if (abs($overlapA - $overlapB) <= 0.05) {
            try {
                $decision = $this->llmClient->judge($case->question, $case->gold, $draftA, $draftB);
                $winner = $decision->winner;
                $method = 'llm';
                $reasoning = $decision->reasoning;
            } catch (Throwable $exception) {
                Log::warning('LLM judge failed; using deterministic overlap result.', [
                    'eval_case_id' => $case->id,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return $case->judgeRuns()->create([
            'draft_a' => $draftA,
            'draft_b' => $draftB,
            'winner' => $winner,
            'overlap_a' => $overlapA,
            'overlap_b' => $overlapB,
            'method' => $method,
            'reasoning' => $reasoning,
        ]);
    }
}
