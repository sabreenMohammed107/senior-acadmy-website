<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Videos: home reel list (home), tech library (library) and student videos (student). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('section', 20)->index();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('topic', 50)->nullable();
            $table->string('level', 30)->nullable();
            $table->string('kind', 50)->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('student_name')->nullable();
            $table->string('duration', 20)->nullable();
            $table->string('icon', 50)->nullable();
            $table->string('url')->nullable(); // YouTube link or .mp4 path; empty shows a placeholder
            $table->string('poster')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
