<?php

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
        Schema::create('student_homework_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_id')->constrained('homeworks')->cascadeOnDelete(); // الواجب
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // الطالب
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete(); // السؤال
            $table->foreignId('option_id')->nullable()->constrained('question_options')->cascadeOnDelete(); // في حالة MCQ
            $table->text('answer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_homework_answers');
    }
};
