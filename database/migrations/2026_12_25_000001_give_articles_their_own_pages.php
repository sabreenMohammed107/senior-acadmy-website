<?php

use App\Models\Article;
use App\Models\Page;
use App\Support\SiteCache;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\PageSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Each article now has its own address (/blog/docker-tutorial) for Google to index, and can be a long
 * Markdown text (headings, code, tables) instead of plain paragraphs.
 * - The 20 DevOps articles and lessons in database/seeders/data/articles are added; one that already
 *   exists (by slug) is left as it is, so nothing edited in the admin is overwritten.
 * - The six older articles get a cover image where they have none.
 * - The blog page's search title changes only while it is still the original one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->json('body')->nullable()->change();
            $table->longText('content')->nullable()->after('body'); // Markdown; used instead of body + code_snippet
            $table->string('seo_title')->nullable()->after('title');
            $table->string('kind', 20)->default('article')->after('slug'); // article | lesson
        });

        foreach (ArticleSeeder::rows() as $row) {
            $article = Article::firstWhere('slug', $row['slug']);
            if (! $article) {
                // the older six come from the seeder on a new install; on the live site they already exist
                if (filled($row['content'] ?? null)) {
                    Article::create($row);
                }
            } elseif (! $article->cover_image) {
                $article->update(['cover_image' => $row['cover_image']]);
            }
        }

        $blog = collect(PageSeeder::pages())->firstWhere('key', 'blog');
        Page::where('key', 'blog')->where('title', 'تقنية — Senior Academy')
            ->update(['title' => $blog['title'], 'meta_description' => $blog['meta_description']]);

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['content', 'seo_title', 'kind']);
        });
    }
};
