<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // What visitors send from the site's forms: bookings, call requests, instructor and CV applications, reviews.
        Schema::create('form_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->index();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->json('data')->nullable();
            $table->string('attachment')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('notes')->nullable();
            $table->string('page')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->json('topics')->nullable();
            $table->json('job_roles')->nullable();
            $table->string('source', 30)->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('form_submissions');
    }
};
