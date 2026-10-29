<?php

namespace App\Http\Controllers;

use App\Models\EvalCase;
use App\Models\JudgeRun;
use App\Services\EvalJudge;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EvalDeskController extends Controller
{
    public function index(Request $request): Response
    {
        $cases = EvalCase::query()->orderBy('id')->get();
        $requestedCaseId = (int) $request->query('case');
        $selectedCase = $cases->first(fn (EvalCase $case): bool => $case->id === $requestedCaseId) ?? $cases->first();
        $result = $selectedCase?->judgeRuns()->latest()->first();

        return $this->page($cases->values()->all(), $selectedCase, $result);
    }

    public function evaluate(Request $request, EvalJudge $judge): Response
    {
        $validated = $request->validate([
            'eval_case_id' => ['required', 'integer', 'exists:eval_cases,id'],
            'draft_a' => ['required', 'string', 'max:4000'],
            'draft_b' => ['required', 'string', 'max:4000'],
        ]);

        $case = EvalCase::query()->whereKey($validated['eval_case_id'])->firstOrFail();
        $run = $judge->run($case, $validated['draft_a'], $validated['draft_b']);

        return $this->page(EvalCase::query()->orderBy('id')->get()->values()->all(), $case, $run);
    }

    /** @param array<int, EvalCase> $cases */
    private function page(array $cases, ?EvalCase $selectedCase, ?JudgeRun $result): Response
    {
        return Inertia::render('Welcome', [
            'cases' => array_map(fn (EvalCase $case): array => [
                'id' => $case->id,
                'question' => $case->question,
                'gold' => $case->gold,
                'draftA' => $case->draft_a,
                'draftB' => $case->draft_b,
            ], $cases),
            'selectedCaseId' => $selectedCase?->id,
            'result' => $result === null ? null : [
                'id' => $result->id,
                'winner' => $result->winner,
                'overlapA' => (float) $result->overlap_a,
                'overlapB' => (float) $result->overlap_b,
                'method' => $result->method,
                'reasoning' => $result->reasoning,
            ],
            'geminiEnabled' => filled(config('services.gemini.key')),
        ]);
    }
}
