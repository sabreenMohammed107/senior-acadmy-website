<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * The diploma's "Pipeline" section on the home page (its title, parts, goal card and
 * gifts) was written in the page's script; it becomes editable from the course's page.
 */
return new class extends Migration
{
    /** What the home page showed until now, so the live site looks the same after migrating. */
    public const DEVOPS = [
        'pipeline_title' => 'Pipeline #2026',
        'pipeline_branch' => 'devops-diploma / main',
        'pipeline_hint' => 'عدّي على أي job وشوف مكانها في الـ ∞',
        'pipeline_parts' => [
            ['Foundations', 'الأساسيات', 4],
            ['Build & Run', 'Containers و Orchestration', 4],
            ['Ship & Operate', 'Automation و Cloud و CI/CD', 7],
            ['Prove it', 'المشاريع والتخرج', 4],
        ],
        'pipeline_goal' => 'أول وظيفة DevOps',
        'pipeline_goal_env' => 'junior-devops-engineer',
        'pipeline_projects_stage' => 16,
        'pipeline_perks' => [
            ['award', 'هدية الحجز: كورس Linux Administration 1 المسجل'],
            ['infinity', 'Lifetime Access للمحاضرات والـ Labs المسجلة'],
            ['users', 'Lifetime Membership في الـ DevOps Community'],
        ],
    ];

    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('pipeline_title')->nullable();
            $table->string('pipeline_branch')->nullable();
            $table->string('pipeline_hint')->nullable();
            $table->json('pipeline_parts')->nullable();
            $table->string('pipeline_goal')->nullable();
            $table->string('pipeline_goal_env')->nullable();
            $table->unsignedSmallInteger('pipeline_projects_stage')->nullable();
            $table->json('pipeline_perks')->nullable();
        });

        DB::table('courses')->where('slug', 'devops-diploma')->update(array_map(
            fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v,
            self::DEVOPS,
        ));
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(array_keys(self::DEVOPS));
        });
    }
};
