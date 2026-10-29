<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eval_cases', function (Blueprint $table): void {
            $table->id();
            $table->text('question');
            $table->text('gold');
            $table->text('draft_a');
            $table->text('draft_b');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eval_cases');
    }
};
