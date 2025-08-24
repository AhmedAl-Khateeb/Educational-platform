<?php

use App\Enums\FormatQuestionEnum;
use App\Enums\TypeQuestionEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->tinyInteger('format')->default(FormatQuestionEnum::MCQ);
            $table->boolean('status')->default(true);
            $table->boolean('bank')->default(false);
            $table->foreignId('lesson_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
