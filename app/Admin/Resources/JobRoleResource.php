<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\JobRole;
use Illuminate\Database\Eloquent\Model;

class JobRoleResource extends Resource
{
    public static string $model = JobRole::class;

    public static string $slug = 'job-roles';

    public static string $label = 'مجالات الوظائف';

    public static string $singular = 'مجال';

    public static string $group = 'المدونة والوظائف';

    public static string $icon = 'tag';

    public static array $search = ['name'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'المجال')->required()->ltr()->unique('job_roles'),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::belongsTo('course_id', 'الكورس اللي بيأهل للمجال', Course::class),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'المجال')->ltr(),
            Column::make('course.title', 'الكورس المرشح'),
            Column::make('posts', 'الوظائف')->count(),
        ];
    }

    public static function with(): array
    {
        return ['course', 'posts'];
    }

    public static function related(Model $record): array
    {
        return [['label' => 'وظائف المجال', 'resource' => 'job-posts', 'key' => 'job_role_id', 'count' => $record->posts()->count()]];
    }
}
