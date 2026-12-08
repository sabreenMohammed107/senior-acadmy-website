<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * What kind of project a course module is (lecture, recorded or case_study): the DevOps
 * Workshop's 25 projects are grouped into stages that mix the three kinds.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->string('kind', 20)->nullable()->after('lab');
        });
    }

    public function down(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->dropColumn('kind');
        });
    }
};
