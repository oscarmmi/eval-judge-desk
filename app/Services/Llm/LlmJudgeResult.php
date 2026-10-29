<?php

namespace App\Services\Llm;

final readonly class LlmJudgeResult
{
    public function __construct(
        public string $winner,
        public string $reasoning,
    ) {}
}
