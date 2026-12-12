<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Str;

/** Turns an article's text into the HTML its page shows, and its headings into a table of contents. */
class ArticleBody
{
    /** @return array{html: string, toc: list<array{id: string, text: string}>} */
    public static function render(Article $article): array
    {
        if (blank($article->content)) {
            return ['html' => self::paragraphs($article), 'toc' => []];
        }

        $html = Str::markdown($article->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        $toc = [];
        $html = preg_replace_callback('~<h2>(.*?)</h2>~s', function ($m) use (&$toc) {
            $id = 's'.(count($toc) + 1);
            $toc[] = ['id' => $id, 'text' => html_entity_decode(strip_tags($m[1]), ENT_QUOTES)];

            return '<h2 id="'.$id.'">'.$m[1].'</h2>';
        }, $html);

        // Wide tables scroll on their own; images keep their place while they load.
        $html = str_replace(['<table>', '</table>'], ['<div class="tscroll"><table>', '</table></div>'], $html);
        $html = preg_replace_callback('~<img src="/(assets/[\w./-]+)"~', function ($m) {
            $size = @getimagesize(public_path($m[1]));

            return '<img src="'.e(media_url($m[1])).'" loading="lazy" decoding="async"'.($size ? ' '.$size[3] : '');
        }, $html);

        return ['html' => $html, 'toc' => $toc];
    }

    /** The short articles: one paragraph per line, with the code after the first. */
    protected static function paragraphs(Article $article): string
    {
        $html = '';
        foreach (array_values($article->body ?? []) as $i => $text) {
            $html .= '<p>'.e($text).'</p>';
            if ($i === 0 && filled($article->code_snippet)) {
                $html .= '<pre><code>'.e($article->code_snippet).'</code></pre>';
            }
        }

        return $html;
    }
}
