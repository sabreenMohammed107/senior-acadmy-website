<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * The course page's projects heading ("الـ 6 مشاريع الكبرى") and the line under it were
 * written in the page's script; each course can now set its own. Empty keeps the old text.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('projects_title')->nullable();
            $table->string('projects_subtitle')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['projects_title', 'projects_subtitle']);
        });
    }
};
