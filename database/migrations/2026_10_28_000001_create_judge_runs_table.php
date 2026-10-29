<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('judge_runs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('eval_case_id')->constrained()->cascadeOnDelete();
            $table->text('draft_a');
            $table->text('draft_b');
            $table->string('winner', 1);
            $table->decimal('overlap_a', 5, 4);
            $table->decimal('overlap_b', 5, 4);
            $table->string('method', 10);
            $table->text('reasoning')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('judge_runs');
    }
};
