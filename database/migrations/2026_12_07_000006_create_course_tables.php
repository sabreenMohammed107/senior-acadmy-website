<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Courses and their structured content. Simple string lists (tools, prerequisites,
 * audience, outcomes...) are JSON columns; items with their own fields get child tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_categories', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('course_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('icon', 50)->nullable();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('level')->nullable();
            $table->unsignedSmallInteger('weeks')->nullable();
            $table->unsignedSmallInteger('lectures')->nullable();
            $table->unsignedSmallInteger('hours')->nullable();
            $table->string('mode')->nullable();
            $table->string('days')->nullable();
            $table->string('time')->nullable();
            $table->json('starts')->nullable();
            $table->unsignedSmallInteger('seats')->nullable();
            $table->unsignedTinyInteger('featured_rank')->nullable(); // 1 = flagship, 2, 3
            $table->boolean('is_listed')->default(false); // shown among the 6 programs on courses page
            $table->boolean('is_active')->default(true);
            $table->text('description');
            $table->text('project')->nullable();
            $table->string('certificate')->nullable();
            $table->text('requirement')->nullable();
            $table->text('note')->nullable();
            $table->json('tools')->nullable();
            $table->json('prereq')->nullable();
            $table->json('audience')->nullable();
            $table->json('outcomes')->nullable();
            $table->json('positions')->nullable();
            $table->json('roadmap')->nullable();
            $table->json('bonuses')->nullable();
            $table->json('included')->nullable(); // [[count, label_ar, label_en]]

            // course detail page extras
            $table->string('syllabus_pdf')->nullable();
            $table->string('syllabus_pdf_size')->nullable();
            $table->string('salary')->nullable();
            $table->text('gift_text')->nullable();
            $table->text('company_text')->nullable();
            $table->json('page_outcomes')->nullable();
            $table->json('page_positions')->nullable();
            $table->json('recorded_info')->nullable(); // {inc: [...], upgrade: '...'}
            $table->json('next_steps')->nullable(); // [[course_slug, reason]]
            $table->json('grad_projects')->nullable(); // [{name, t, url, img}]
            $table->string('verify_id')->nullable();

            // program card on the courses page
            $table->string('program_key', 10)->nullable();
            $table->string('card_number', 5)->nullable();
            $table->string('card_tag')->nullable();
            $table->string('card_title')->nullable();
            $table->string('short_name')->nullable();
            $table->text('card_description')->nullable();
            $table->string('card_fit')->nullable();
            $table->json('card_stats')->nullable(); // [[value, label]]
            $table->string('card_color', 20)->nullable();
            $table->string('path_step')->nullable();

            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body')->nullable();
            $table->text('lab')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('week_label')->nullable();
            $table->string('icon', 50)->nullable();
            $table->json('lectures')->nullable();
            $table->json('hands_on')->nullable();
            $table->text('lab')->nullable();
            $table->text('case_study')->nullable();
            $table->boolean('is_exam')->default(false);
            $table->boolean('is_self_paced')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('goal')->nullable();
            $table->unsignedSmallInteger('from_index')->default(0); // first module index of the phase
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type')->nullable();
            $table->string('icon', 50)->nullable();
            $table->text('description')->nullable();
            $table->json('tools')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /* icon + title + text blocks on the course page: mentorship, week, after, laptop */
        Schema::create('course_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('section', 30);
            $table->string('icon', 50)->nullable();
            $table->string('title');
            $table->text('body')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'section']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_highlights');
        Schema::dropIfExists('course_videos');
        Schema::dropIfExists('course_projects');
        Schema::dropIfExists('course_levels');
        Schema::dropIfExists('course_phases');
        Schema::dropIfExists('course_stages');
        Schema::dropIfExists('course_modules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('course_categories');
    }
};
