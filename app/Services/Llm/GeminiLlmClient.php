<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiLlmClient implements LlmClient
{
    public function judge(string $question, string $gold, string $draftA, string $draftB): LlmJudgeResult
    {
        $apiKey = (string) config('services.gemini.key');
        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $prompt = implode("\n", [
            'You are an evaluation judge for a customer support desk.',
            'Choose the draft that best answers the customer using the gold answer as ground truth.',
            'Return only JSON with keys "winner" (A or B) and "reasoning" (one short sentence).',
            "Customer question: {$question}",
            "Gold answer: {$gold}",
            "Draft A: {$draftA}",
            "Draft B: {$draftB}",
        ]);

        $response = Http::timeout(12)
            ->connectTimeout(5)
            ->acceptJson()
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => ['responseMimeType' => 'application/json'],
            ])
            ->throw()
            ->json('candidates.0.content.parts.0.text');

        if (! is_string($response)) {
            throw new RuntimeException('Gemini did not return a judge response.');
        }

        $result = json_decode($response, true);

        if (! is_array($result) || ! in_array($result['winner'] ?? null, ['A', 'B'], true)) {
            throw new RuntimeException('Gemini returned an invalid judge decision.');
        }

        return new LlmJudgeResult(
            $result['winner'],
            is_string($result['reasoning'] ?? null) ? $result['reasoning'] : 'Selected the draft that best matches the gold answer.',
        );
    }
}
