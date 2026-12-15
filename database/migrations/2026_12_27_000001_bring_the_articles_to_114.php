<?php

use App\Models\Article;
use App\Support\SiteCache;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

/*
 * 84 more articles (database/seeders/data/articles, 025 and up), 114 in all, each with its own date.
 * - One that already exists (by slug) is left as it is, so nothing edited in the admin is overwritten.
 * - The first 24 were all dated 2026-12-13; each takes its own date, only while it still has that one.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (ArticleSeeder::rows() as $row) {
            if (blank($row['content'] ?? null)) {
                continue; // the older six keep their dates
            }

            $article = Article::firstWhere('slug', $row['slug']);
            if (! $article) {
                Article::create($row);
            } elseif ($article->published_at?->toDateString() === '2026-12-13') {
                $article->update(['published_at' => $row['published_at']]);
            }
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // the articles stay: they may have been edited in the admin
    }
};
