<?php

use App\Models\Course;
use App\Models\CourseVideo;
use App\Models\Video;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Real videos instead of placeholders: reels from facebook.com/seniorsteps.tech (embedded) and five
 * photo videos made from the academy's own albums (public/assets/videos). The home placeholders are
 * hidden, the library placeholders move after the real videos, and the DevOps course's three empty
 * video slots get links. Rows someone already edited in the admin are left alone.
 */
return new class extends Migration
{
    private const PLACEHOLDERS = ['إزاي تبدأ في DevOps سنة 2027', 'Kubernetes في 20 دقيقة', 'مشروع تخرج: GitOps على EKS',
        'Terraform: أول VPC بالكود', 'Mock interview: DevOps Engineer', 'يوم في حياة SRE'];

    private const COURSE_VIDEOS = [
        'فيديو تعريفي بالدبلومة' => ['url' => 'https://www.facebook.com/seniorsteps.tech/videos/1388895669646874/'],
        'نظام الـ Dual Mentorship' => ['url' => 'https://www.facebook.com/seniorsteps.tech/videos/2280325365872859/'],
        'الإنترفيو النهائي One-to-One' => ['url' => '/assets/videos/mentor-sessions.mp4', 'image' => 'assets/videos/mentor-sessions.jpg'],
    ];

    public function up(): void
    {
        $devops = Course::where('slug', 'devops-diploma')->value('id');

        Video::where('section', 'home')->whereIn('title', self::PLACEHOLDERS)
            ->where(fn ($q) => $q->whereNull('url')->orWhere('url', ''))->update(['is_active' => false]);

        Video::where('section', 'library')->where(fn ($q) => $q->whereNull('url')->orWhere('url', ''))
            ->increment('sort_order', 10);

        $data = require database_path('seeders/data/videos.php');
        foreach ($data as $row) {
            if (empty($row['url'])) {
                continue; // placeholders are already in the table
            }
            $course = $row['course'] ?? null;
            unset($row['course']);
            $row['course_id'] = $course === 'devops-diploma' ? $devops : null;
            Video::firstOrCreate(['section' => $row['section'], 'title' => $row['title']], $row);
        }

        if ($devops) {
            foreach (self::COURSE_VIDEOS as $title => $values) {
                CourseVideo::where('course_id', $devops)->where('title', $title)
                    ->where(fn ($q) => $q->whereNull('url')->orWhere('url', ''))->update($values);
            }
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
