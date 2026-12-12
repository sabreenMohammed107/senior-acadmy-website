<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Database\Eloquent\Model;

class CourseResource extends Resource
{
    public static string $model = Course::class;

    public static string $slug = 'courses';

    public static string $label = 'الكورسات';

    public static string $singular = 'كورس';

    public static string $group = 'الكورسات';

    public static string $icon = 'academic';

    public static array $search = ['title', 'title_en', 'slug'];

    public static bool $copyFields = true;

    public static function fields(): array
    {
        $courses = Course::orderBy('sort_order')->pluck('title', 'slug')->all();

        return [
            Field::text('title', 'اسم الكورس')->required()->section('الأساسيات'),
            Field::text('title_en', 'الاسم بالإنجليزي')->ltr(),
            Field::text('slug', 'الرابط (slug)')->required()->ltr()->unique('courses')->rules('alpha_dash')->help('بيظهر في لينك الكورس: /courses/slug'),
            Field::belongsTo('course_category_id', 'المسار', CourseCategory::class, 'name'),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::text('level', 'المستوى'),
            Field::textarea('description', 'الوصف', 3)->required(),
            Field::boolean('is_listed', 'ظاهر في البرامج الـ 6')->help('الكورسات اللي مش ظاهرة ليها صفحة تفاصيل بس.'),
            Field::boolean('is_active', 'مفعّل')->default(true),
            Field::number('featured_rank', 'ترتيب البرنامج المميز')->help('1 = البرنامج الأساسي، 2 و 3 للبرامج اللي بعده.'),
            Field::number('sort_order', 'الترتيب')->default(0),

            Field::number('weeks', 'عدد الأسابيع')->section('المدة والمواعيد'),
            Field::number('lectures', 'عدد المحاضرات'),
            Field::number('hours', 'عدد الساعات'),
            Field::number('seats', 'عدد الأماكن'),
            Field::text('mode', 'نظام الحضور'),
            Field::text('days', 'الأيام'),
            Field::text('time', 'الوقت'),
            Field::lines('starts', 'تواريخ البداية', 3)->ltr()->help('كل تاريخ في سطر بصيغة YYYY-MM-DD.'),

            Field::text('certificate', 'الشهادة')->wide()->section('المحتوى'),
            Field::textarea('project', 'مشروع التخرج', 2),
            Field::textarea('requirement', 'شرط الالتحاق', 2),
            Field::textarea('note', 'ملاحظة', 2),
            Field::lines('tools', 'الأدوات')->ltr()->help('كل أداة في سطر.'),
            Field::lines('prereq', 'المتطلبات المسبقة'),
            Field::lines('audience', 'مين يحضر'),
            Field::lines('outcomes', 'هتطلع قادر على (صندوق جنب المتطلبات)')
                ->help('بيظهر في صندوق صغير جنب "المتطلبات المسبقة" و"مين يحضر". القايمة الكبيرة اللي في أول صفحة الكورس في قسم "صفحة الكورس" تحت.'),
            Field::lines('positions', 'الوظائف المستهدفة (صندوق جنب المتطلبات)')
                ->help('بيظهر في صندوق صغير جنب "المتطلبات المسبقة" و"مين يحضر". الوظايف اللي بتظهر كـ tags في أول صفحة الكورس في قسم "صفحة الكورس" تحت.'),
            Field::lines('roadmap', 'مراحل الـ Roadmap'),
            Field::lines('bonuses', 'المميزات'),
            Field::tuple('included', 'ده متضمن', [
                Field::number('0', 'العدد'), Field::text('1', 'بالعربي'), Field::text('2', 'بالإنجليزي')->ltr(),
            ]),

            Field::file('syllabus_pdf', 'المنهج PDF', 'syllabus')->section('صفحة الكورس'),
            Field::text('syllabus_pdf_size', 'حجم المنهج')->placeholder('47 صفحة · 7 MB'),
            Field::url('intro_video', 'الفيديو التعريفي')->help('زرار "الفيديو التعريفي" في أول صفحة الكورس. لينك يوتيوب أو فيسبوك أو ملف mp4. فاضي = الزرار مش بيظهر.'),
            Field::text('salary', 'رينج المرتبات')->help('فاضي = القسم مش بيظهر.'),
            Field::text('verify_id', 'رقم تحقق تجريبي')->ltr(),
            Field::textarea('gift_text', 'هدية الحجز', 2),
            Field::textarea('company_text', 'ملاحظة الشركات', 2),
            Field::lines('page_outcomes', 'هتطلع قادر على إيه (القايمة الكبيرة في أول صفحة الكورس)')
                ->help('كل نقطة في سطر. بتظهر تحت عنوان "هتطلع قادر تعمل على إيه؟" في أول صفحة الكورس.'),
            Field::lines('page_positions', 'الوظايف المستهدفة (الـ tags اللي في أول صفحة الكورس)')->ltr()
                ->help('كل وظيفة في سطر. بتظهر كـ tags تحت "الوظايف اللي الدبلومة بتأهلك ليها" في أول صفحة الكورس، ومعاها رينج المرتبات لو متسجل.'),
            Field::json('recorded_info', 'التسجيلات', 4)->help('{"inc": [...], "upgrade": "..."}'),
            Field::tuple('next_steps', 'الخطوة الجاية', [
                Field::select('0', 'الكورس', $courses), Field::text('1', 'السبب'),
            ]),
            Field::text('projects_title', 'عنوان قسم المشاريع')
                ->placeholder('الـ {n} مشاريع الكبرى')
                ->help('{n} = عدد المشاريع من تاب "المشاريع". فاضي = "الـ {n} مشاريع الكبرى"، أو "المشروع النهائي" لو مشروع واحد.'),
            Field::text('projects_subtitle', 'السطر اللي تحت عنوان المشاريع')->wide()
                ->placeholder('كل مشروع بتسلّمه على GitHub، وبيبقى جزء من الـ Portfolio بتاعك.')
                ->help('فاضي = الجملة الحالية.'),
            Field::repeater('grad_projects', 'مشاريع الخريجين', [
                Field::text('name', 'الاسم'), Field::text('t', 'المشروع'), Field::url('url', 'GitHub'), Field::text('img', 'الصورة')->ltr(),
            ]),

            Field::text('pipeline_title', 'العنوان')->ltr()->section('قسم الـ Pipeline في الصفحة الرئيسية')
                ->placeholder('Pipeline #2026')->help('بيظهر للدبلومة بس (devops-diploma). المراحل والمشاريع نفسها من تابات "مراحل الدبلومة" و"المشاريع".'),
            Field::text('pipeline_branch', 'السطر اللي جنب العنوان')->ltr()->placeholder('devops-diploma / main'),
            Field::text('pipeline_hint', 'الجملة اللي على الشمال')->wide()->placeholder('عدّي على أي job وشوف مكانها في الـ ∞'),
            Field::tuple('pipeline_parts', 'الأجزاء (بالترتيب)', [
                Field::text('0', 'العنوان بالإنجليزي')->ltr(), Field::text('1', 'الوصف بالعربي'), Field::number('2', 'عدد المراحل'),
            ])->help('كل جزء بياخد المراحل اللي بعد الجزء اللي قبله بالعدد ده، بترتيب تاب "مراحل الدبلومة". عدد الأجزاء والمراحل اللي فوق بيتحسب لوحده.'),
            Field::text('pipeline_goal', 'كارت الوظيفة: العنوان')->placeholder('أول وظيفة DevOps'),
            Field::text('pipeline_goal_env', 'كارت الوظيفة: الـ env')->ltr()->placeholder('junior-devops-engineer'),
            Field::number('pipeline_projects_stage', 'رقم مرحلة المشاريع الفاينال')
                ->help('عليها علامة P1–P6، وبيظهر تحت: "6 مشاريع فاينال في المرحلة 16". عدد المشاريع من تاب "المشاريع".'),
            Field::tuple('pipeline_perks', 'الهدايا اللي تحت', [
                Field::text('0', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()), Field::text('1', 'الكلام'),
            ]),

            Field::text('program_key', 'كود البرنامج')->ltr()->section('كارت البرنامج (صفحة الكورسات)')->help('dv، aw، ws، k8، os، lx'),
            Field::text('card_number', 'الرقم')->ltr(),
            Field::text('card_tag', 'التاج'),
            Field::text('card_title', 'العنوان')->ltr(),
            Field::text('short_name', 'الاسم المختصر')->ltr(),
            Field::color('card_color', 'اللون'),
            Field::textarea('card_description', 'الوصف', 2),
            Field::text('card_fit', 'مناسب لـ')->wide(),
            Field::text('path_step', 'سطر المسار'),
            Field::tuple('card_stats', 'أرقام الكارت', [
                Field::text('0', 'الرقم')->ltr(), Field::text('1', 'الوصف'),
            ]),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'الكورس'),
            Column::make('slug', 'الرابط')->ltr(),
            Column::make('category.name', 'المسار'),
            Column::make('is_listed', 'ظاهر')->boolean(),
            Column::make('is_active', 'مفعّل')->boolean(),
            Column::make('sort_order', 'الترتيب'),
        ];
    }

    public static function with(): array
    {
        return ['category'];
    }

    public static function filters(): array
    {
        return [
            'course_category_id' => ['label' => 'المسار', 'options' => CourseCategory::orderBy('sort_order')->pluck('name', 'id')->all()],
            'is_listed' => ['label' => 'الظهور', 'options' => [1 => 'ظاهر في البرامج', 0 => 'مش ظاهر']],
        ];
    }

    public static function related(Model $record): array
    {
        // Everything that belongs to the course, as tabs on its page.
        $links = [
            ['المنهج (Modules)', 'course-modules', $record->modules()->count()],
            ['مراحل الدبلومة', 'course-stages', $record->stages()->count()],
            ['الـ Phases', 'course-phases', $record->phases()->count()],
            ['المستويات', 'course-levels', $record->levels()->count()],
            ['المشاريع', 'course-projects', $record->projects()->count()],
            ['الفيديوهات', 'course-videos', $record->videos()->count()],
            ['بلوكات صفحة الكورس', 'course-highlights', $record->highlights()->count()],
            ['الأسئلة الشائعة', 'faqs', $record->faqs()->count()],
            ['الدفعات والمواعيد', 'cohorts', $record->cohorts()->count()],
        ];

        return array_map(fn ($l) => ['label' => $l[0], 'resource' => $l[1], 'key' => 'course_id', 'count' => $l[2]], $links);
    }
}
