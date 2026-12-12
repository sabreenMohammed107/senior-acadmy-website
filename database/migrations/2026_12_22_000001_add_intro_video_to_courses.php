<?php

use App\Models\Course;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * The course's intro video: the "الفيديو التعريفي" button at the top of its page, edited on the
 * course itself (صفحة الكورس ← الفيديو التعريفي), apart from the course's video list.
 * YouTube, Facebook or an mp4 link; empty = no button. The DevOps diploma keeps the video its
 * button played until now.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('courses', 'intro_video')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->string('intro_video')->nullable()->after('syllabus_pdf_size');
            });
        }

        Course::where('slug', 'devops-diploma')->where(fn ($q) => $q->whereNull('intro_video')->orWhere('intro_video', ''))
            ->update(['intro_video' => 'https://www.facebook.com/seniorsteps.tech/videos/1388895669646874/']);
        app(\App\Support\SiteCache::class)->flush();
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('intro_video');
        });
    }
};
