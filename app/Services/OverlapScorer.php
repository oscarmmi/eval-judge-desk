<?php

namespace App\Services;

class OverlapScorer
{
    /**
     * Score the share of unique gold-answer tokens present in a draft.
     * Token order is intentionally ignored so exact identifiers still count.
     */
    public function score(string $gold, string $draft): float
    {
        $goldTokens = $this->tokens($gold);

        if ($goldTokens === []) {
            return 0.0;
        }

        $draftTokens = array_fill_keys($this->tokens($draft), true);
        $matches = count(array_intersect_key(array_fill_keys($goldTokens, true), $draftTokens));

        return round($matches / count($goldTokens), 4);
    }

    /** @return list<string> */
    private function tokens(string $text): array
    {
        $tokens = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY);

        return $tokens === false ? [] : array_values(array_unique($tokens));
    }
}
