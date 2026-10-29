<?php

namespace App\Services\Llm;

interface LlmClient
{
    public function judge(string $question, string $gold, string $draftA, string $draftB): LlmJudgeResult;
}
