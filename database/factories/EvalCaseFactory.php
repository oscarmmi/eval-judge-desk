<?php

namespace Database\Factories;

use App\Models\EvalCase;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvalCase> */
class EvalCaseFactory extends Factory
{
    protected $model = EvalCase::class;

    public function definition(): array
    {
        return [
            'question' => fake()->sentence(),
            'gold' => fake()->paragraph(),
            'draft_a' => fake()->paragraph(),
            'draft_b' => fake()->paragraph(),
        ];
    }
}
