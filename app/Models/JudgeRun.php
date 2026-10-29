<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JudgeRun extends Model
{
    protected $fillable = [
        'eval_case_id',
        'draft_a',
        'draft_b',
        'winner',
        'overlap_a',
        'overlap_b',
        'method',
        'reasoning',
    ];

    /** @return BelongsTo<EvalCase, $this> */
    public function evalCase(): BelongsTo
    {
        return $this->belongsTo(EvalCase::class);
    }
}
