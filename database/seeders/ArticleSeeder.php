<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::rows() as $row) {
            Article::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /**
     * Every article the site ships with: the Markdown files in data/articles (in file-name order),
     * then the six short ones in data/articles.php.
     *
     * @return list<array<string, mixed>>
     */
    public static function rows(): array
    {
        $files = glob(database_path('seeders/data/articles/*.md'));
        sort($files);

        return array_merge(array_map(self::parse(...), $files), require database_path('seeders/data/articles.php'));
    }

    /** A file is "key: value" lines between two --- lines, then the article in Markdown. */
    protected static function parse(string $file): array
    {
        [, $head, $content] = preg_split('/^---\s*$/m', str_replace("\r\n", "\n", file_get_contents($file)), 3);

        $row = [];
        foreach (explode("\n", trim($head)) as $line) {
            [$key, $value] = explode(':', $line, 2);
            $row[trim($key)] = trim($value);
        }

        $row['content'] = trim($content);
        $row['read_minutes'] = max(3, (int) round(count(preg_split('/\s+/u', $row['content'])) / 130)); // slower than prose: there is code to read and try
        $row['cover_image'] = 'assets/blog/'.$row['slug'].'.webp';

        return $row;
    }
}
