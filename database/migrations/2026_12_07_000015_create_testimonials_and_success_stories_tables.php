<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /* Verified student feedback. */
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20)->nullable(); // course, instructor, job, general
            $table->string('date', 20)->nullable();
            $table->string('cohort', 50)->nullable();
            $table->unsignedTinyInteger('stars')->nullable();
            $table->text('text');
            $table->string('screenshot')->nullable();
            $table->string('proof_url', 500)->nullable();
            $table->string('source', 30)->nullable();
            $table->string('photo')->nullable();
            $table->string('instructor')->nullable();
            $table->json('tags')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        /* Graduates who got hired. */
        Schema::create('success_stories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('title');
            $table->string('company');
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('date', 20)->nullable();
            $table->string('cohort', 50)->nullable();
            $table->string('linkedin', 500)->nullable();
            $table->string('photo')->nullable();
            $table->string('logo')->nullable();
            $table->string('before')->nullable();
            $table->string('months', 10)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->text('why')->nullable();
            $table->text('journey')->nullable();
            $table->text('project')->nullable();
            $table->text('interview')->nullable();
            $table->text('quote')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('success_stories');
        Schema::dropIfExists('testimonials');
    }
};
