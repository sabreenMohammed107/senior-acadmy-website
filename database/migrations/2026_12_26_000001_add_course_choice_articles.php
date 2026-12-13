<?php

use App\Models\Article;
use App\Support\SiteCache;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

/*
 * Adds the four articles for people choosing a course (price, DevOps or AWS, how to choose, programming needed).
 * One that already exists (by slug) is left as it is, so nothing edited in the admin is overwritten.
 */
return new class extends Migration
{
    protected const SLUGS = ['devops-course-price-egypt', 'devops-or-aws-first', 'how-to-choose-devops-course', 'devops-without-programming'];

    public function up(): void
    {
        foreach (ArticleSeeder::rows() as $row) {
            if (in_array($row['slug'], self::SLUGS, true)) {
                Article::firstOrCreate(['slug' => $row['slug']], $row);
            }
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Article::whereIn('slug', self::SLUGS)->delete();
    }
};
