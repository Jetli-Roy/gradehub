<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_formulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_section_id')->constrained();
            $table->unsignedTinyInteger('quizzes')->default(20);
            $table->unsignedTinyInteger('activities')->default(20);
            $table->unsignedTinyInteger('exam')->default(40);
            $table->unsignedTinyInteger('project')->default(20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_formulas');
    }
};
