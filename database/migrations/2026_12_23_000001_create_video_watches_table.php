<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** How long each visit watched a course's intro video: one row per visit, course and video (see App\Models\VideoWatch). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_watches', function (Blueprint $table) {
            $table->id();
            $table->string('visit', 40);
            $table->string('visitor', 40)->index();
            $table->unsignedBigInteger('visitor_no')->nullable();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('video', 20);
            $table->unsignedInteger('seconds')->default(0);
            $table->unsignedInteger('seen')->default(0);
            $table->unsignedInteger('duration')->default(0);
            $table->unsignedInteger('last_position')->default(0);
            $table->boolean('completed')->default(false);
            $table->timestamp('played_at')->nullable();
            $table->timestamp('whatsapp_at')->nullable();
            $table->foreignId('form_submission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source', 120)->nullable();
            $table->string('device', 10)->nullable();
            $table->boolean('is_staff')->default(false);
            $table->timestamps();

            $table->unique(['visit', 'course_id', 'video']);
            $table->index(['course_id', 'video', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_watches');
    }
};
