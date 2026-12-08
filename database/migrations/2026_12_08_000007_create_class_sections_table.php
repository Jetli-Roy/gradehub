<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_sections', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('subject_id')->constrained();
            $table->foreignId('term_id')->constrained();
            $table->string('section');
            $table->foreignId('educator_id')->constrained('users');
            $table->string('schedule');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_sections');
    }
};
