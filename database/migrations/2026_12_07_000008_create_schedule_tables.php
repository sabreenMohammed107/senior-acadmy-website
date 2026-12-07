<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /* Live cohorts on the schedule (open, already started, or "soon" without a date). */
        Schema::create('cohorts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('theme', 10)->nullable(); // dv, aws, k8s, ws, os, lx (card colour)
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('cycle', 10)->nullable();
            $table->date('start_date')->nullable();
            $table->string('day')->nullable();
            $table->string('time')->nullable();
            $table->string('mode')->nullable();
            $table->string('instructor')->nullable();
            $table->text('requirements')->nullable();
            $table->unsignedInteger('price')->nullable(); // EGP
            $table->string('payment_plan')->nullable();
            $table->json('perks')->nullable();
            $table->string('seats_label')->nullable();
            $table->boolean('returning_discount')->default(false); // 20% for returning Senior students
            $table->string('status', 10)->default('open'); // open, started, soon
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        /* Recorded courses sold at 20% off the live price. */
        Schema::create('recorded_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('theme', 10)->nullable();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->unsignedInteger('price'); // live price in EGP; the discount is applied on display
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recorded_courses');
        Schema::dropIfExists('cohorts');
    }
};
