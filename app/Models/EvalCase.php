<?php

namespace App\Models;

use Database\Factories\EvalCaseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvalCase extends Model
{
    /** @use HasFactory<EvalCaseFactory> */
    use HasFactory;

    protected $fillable = [
        'question',
        'gold',
        'draft_a',
        'draft_b',
    ];

    /** @return HasMany<JudgeRun, $this> */
    public function judgeRuns(): HasMany
    {
        return $this->hasMany(JudgeRun::class);
    }
}
