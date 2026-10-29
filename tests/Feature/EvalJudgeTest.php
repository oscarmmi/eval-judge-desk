<?php

use App\Models\EvalCase;
use App\Models\JudgeRun;
use App\Services\EvalJudge;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\LlmClient;
use App\Services\Llm\LlmJudgeResult;
use Mockery\MockInterface;

it('scores the draft containing the gold order id higher and accepts a guest evaluation', function (): void {
    $case = EvalCase::factory()->create([
        'question' => 'Where is my order HD-48291?',
        'gold' => 'Order HD-48291 shipped October 24 and arrives October 28.',
        'draft_a' => 'Order HD-48291 shipped October 24 and arrives October 28.',
        'draft_b' => 'Your order is on its way and should arrive soon.',
    ]);

    $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'text/html, application/xhtml+xml',
    ])->post(route('evaluate'), [
        'eval_case_id' => $case->id,
        'draft_a' => $case->draft_a,
        'draft_b' => $case->draft_b,
    ])->assertOk();

    $run = JudgeRun::query()->sole();

    expect($run->winner)->toBe('A')
        ->and((float) $run->overlap_a)->toBeGreaterThan((float) $run->overlap_b)
        ->and($run->method)->toBe('overlap');
});

it('binds the offline fake judge when Gemini is not configured', function (): void {
    config(['services.gemini.key' => null]);

    expect(app(LlmClient::class))->toBeInstanceOf(FakeLlmClient::class);
});

it('uses the judge only when overlap scores are within five points', function (): void {
    $case = EvalCase::factory()->create([
        'question' => 'Which reply is more helpful?',
        'gold' => 'Order HD-100 shipped today and arrives tomorrow. Track your package online.',
    ]);

    $client = Mockery::mock(LlmClient::class, function (MockInterface $mock): void {
        $mock->shouldReceive('judge')
            ->once()
            ->andReturn(new LlmJudgeResult('B', 'Draft B answers more directly.'));
    });
    $this->app->instance(LlmClient::class, $client);

    $run = app(EvalJudge::class)->run(
        $case,
        'Order HD-100 shipped today and arrives tomorrow. Track your package online.',
        'Order HD-100 shipped today and arrives tomorrow. Track your package online now, thanks.',
    );

    expect($run->winner)->toBe('B')
        ->and($run->method)->toBe('llm')
        ->and($run->reasoning)->toBe('Draft B answers more directly.');
});

it('falls back to overlap if the optional judge times out or errors', function (): void {
    $case = EvalCase::factory()->create([
        'question' => 'Which reply is more helpful?',
        'gold' => 'Your package ships today and arrives tomorrow.',
    ]);

    $client = Mockery::mock(LlmClient::class, function (MockInterface $mock): void {
        $mock->shouldReceive('judge')->once()->andThrow(new RuntimeException('Network timeout'));
    });
    $this->app->instance(LlmClient::class, $client);

    $run = app(EvalJudge::class)->run(
        $case,
        'Your package ships today and arrives tomorrow.',
        'Your package ships today and arrives tomorrow!',
    );

    expect($run->winner)->toBe('A')->and($run->method)->toBe('overlap');
});
