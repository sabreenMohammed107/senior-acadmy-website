<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Job board. Named job_posts because Laravel's queue already uses the "jobs" table. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('icon', 50)->nullable();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete(); // course that prepares for this role
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('job_role_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('company');
            $table->string('city')->nullable();
            $table->string('mode', 20)->nullable(); // Onsite, Hybrid, Remote
            $table->string('level', 20)->nullable();
            $table->string('type', 30)->nullable();
            $table->date('published_at')->nullable();
            $table->text('excerpt')->nullable();
            $table->json('body')->nullable(); // paragraphs
            $table->json('requirements')->nullable();
            $table->json('tags')->nullable();
            $table->string('image')->nullable();
            $table->string('apply_url', 500)->nullable();
            $table->boolean('is_sample')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posts');
        Schema::dropIfExists('job_roles');
    }
};
