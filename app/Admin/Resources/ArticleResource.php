<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Article;

class ArticleResource extends Resource
{
    public static string $model = Article::class;

    public static string $slug = 'articles';

    public static string $label = 'المقالات';

    public static string $singular = 'مقال';

    public static string $group = 'المدونة والوظائف';

    public static string $icon = 'newspaper';

    public static array $search = ['title', 'excerpt', 'tag'];

    public static array $order = [['published_at', 'desc'], ['id', 'desc']];

    public static function fields(): array
    {
        return [
            Field::text('title', 'العنوان')->required()->wide(),
            Field::text('slug', 'الرابط (slug)')->required()->ltr()->unique('articles')->rules('alpha_dash'),
            Field::text('seo_title', 'عنوان جوجل')->wide()->help('اختياري. لو فاضي بيظهر العنوان العادي. الأفضل أقل من 60 حرف.'),
            Field::select('kind', 'النوع', ['article' => 'مقال', 'lesson' => 'درس عملي'])->required()->default('article'),
            Field::text('tag', 'التاج')->ltr(),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::number('read_minutes', 'مدة القراءة (دقايق)'),
            Field::date('published_at', 'تاريخ النشر'),
            Field::image('cover_image', 'صورة الغلاف', 'articles'),
            Field::textarea('excerpt', 'المقتطف', 2)->help('بيظهر في الكارت وكوصف المقال في جوجل. الأفضل 120 لـ 155 حرف.'),
            Field::textarea('content', 'المقال (Markdown)', 24)->help('عناوين بـ ## وأكواد بين ``` وجداول وروابط. لو فيه نص هنا، الخانتين اللي تحت مش بيظهروا.'),
            Field::lines('body', 'مقال قصير (فقرات)', 6)->rules('required_without:content')->help('للمقالات القصيرة: كل فقرة في سطر.'),
            Field::textarea('code_snippet', 'كود (بيظهر بعد أول فقرة)', 8)->ltr(),
            Field::boolean('is_published', 'منشور')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'العنوان'),
            Column::make('tag', 'التاج')->ltr(),
            Column::make('published_at', 'النشر')->date(),
            Column::make('is_published', 'منشور')->boolean(),
        ];
    }
}
