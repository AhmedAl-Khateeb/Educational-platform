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
        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete(); // الدرس الخاص بالواجب
            $table->string('name'); // اسم الواجب
            $table->dateTime('start_time')->nullable(); // وقت البداية
            $table->dateTime('end_time')->nullable();   // وقت النهاية
            $table->integer('degree')->default(0); // الدرجة الكلية
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeworks');
    }
};
