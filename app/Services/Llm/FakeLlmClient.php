<?php

namespace App\Services\Llm;

class FakeLlmClient implements LlmClient
{
    public function judge(string $question, string $gold, string $draftA, string $draftB): LlmJudgeResult
    {
        // The offline judge is intentionally deterministic: it selects A for an exact tie.
        return new LlmJudgeResult('A', 'Offline demo judge: both drafts are close, so the deterministic tie-break selected Draft A.');
    }
}
