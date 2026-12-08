<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained();
            $table->string('period');
            $table->decimal('quiz', 5, 2)->default(0);
            $table->decimal('activity', 5, 2)->default(0);
            $table->decimal('exam', 5, 2)->default(0);
            $table->decimal('project', 5, 2)->default(0);
            $table->decimal('final', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
