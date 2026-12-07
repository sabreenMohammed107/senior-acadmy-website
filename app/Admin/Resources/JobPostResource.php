<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\JobPost;
use App\Models\JobRole;

class JobPostResource extends Resource
{
    public static string $model = JobPost::class;

    public static string $slug = 'job-posts';

    public static string $label = 'الوظائف';

    public static string $singular = 'وظيفة';

    public static string $group = 'المدونة والوظائف';

    public static string $icon = 'briefcase';

    public static array $search = ['title', 'company', 'city'];

    public static ?string $parent = 'job_role_id';

    public static array $order = [['published_at', 'desc'], ['id', 'desc']];

    public static function fields(): array
    {
        return [
            Field::text('title', 'المسمى الوظيفي')->required()->ltr(),
            Field::text('slug', 'الرابط (slug)')->required()->ltr()->unique('job_posts')->rules('alpha_dash'),
            Field::belongsTo('job_role_id', 'المجال', JobRole::class, 'name'),
            Field::text('company', 'الشركة')->required(),
            Field::text('city', 'المدينة'),
            Field::select('mode', 'نظام العمل', ['Onsite' => 'Onsite', 'Hybrid' => 'Hybrid', 'Remote' => 'Remote']),
            Field::select('level', 'المستوى', ['Entry' => 'Entry', 'Junior' => 'Junior', 'Mid' => 'Mid', 'Senior' => 'Senior']),
            Field::text('type', 'النوع')->ltr()->default('Full-time'),
            Field::date('published_at', 'تاريخ النشر'),
            Field::url('apply_url', 'لينك التقديم')->wide(),
            Field::image('image', 'صورة الكفر', 'jobs')->help('فاضي = كفر بأيقونة المجال.'),
            Field::textarea('excerpt', 'المقتطف', 2),
            Field::lines('body', 'عن الوظيفة', 5)->help('كل فقرة في سطر.'),
            Field::lines('requirements', 'المطلوب', 5),
            Field::lines('tags', 'الأدوات', 3)->ltr(),
            Field::boolean('is_sample', 'وظيفة توضيحية (مش حقيقية)'),
            Field::boolean('is_published', 'منشورة')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'الوظيفة')->ltr(),
            Column::make('company', 'الشركة'),
            Column::make('role.name', 'المجال')->ltr(),
            Column::make('published_at', 'النشر')->date(),
            Column::make('is_sample', 'توضيحية')->boolean(),
            Column::make('is_published', 'منشورة')->boolean(),
        ];
    }

    public static function with(): array
    {
        return ['role'];
    }

    public static function filters(): array
    {
        return ['job_role_id' => ['label' => 'المجال', 'options' => JobRole::orderBy('sort_order')->pluck('name', 'id')->all()]];
    }
}
