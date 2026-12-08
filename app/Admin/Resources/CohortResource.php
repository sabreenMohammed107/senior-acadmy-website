<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Cohort;
use App\Models\Course;

class CohortResource extends Resource
{
    public static string $model = Cohort::class;

    public static string $slug = 'cohorts';

    public static string $label = 'الدفعات';

    public static string $singular = 'دفعة';

    public static string $group = 'الكورسات';

    public static string $icon = 'calendar';

    public static array $search = ['name', 'name_ar', 'cycle', 'instructor'];

    public const STATUSES = ['open' => 'متاح للحجز', 'started' => 'بدأت · الاشتراك متاح', 'running' => 'بدأت', 'soon' => 'جاري التجهيز'];

    public const THEMES = ['dv' => 'DevOps (أحمر)', 'aws' => 'AWS (برتقالي)', 'k8s' => 'Kubernetes (أزرق)', 'ws' => 'Workshop (أخضر)', 'os' => 'OpenShift (بنفسجي)', 'lx' => 'Linux (أصفر)'];

    public static ?string $parent = 'course_id';

    public static function with(): array
    {
        return ['course'];
    }

    public static function filters(): array
    {
        return [
            'course_id' => ['label' => 'الكورس', 'options' => Course::orderBy('sort_order')->pluck('title', 'id')->all()],
            'status' => ['label' => 'الحالة', 'options' => self::STATUSES],
        ];
    }

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->section('الدفعة'),
            Field::select('status', 'الحالة', self::STATUSES)->required()->default('open')->help('"بدأت · الاشتراك متاح" بتتحسب كمان لوحدها لما التاريخ يعدّي. "بدأت" بتشيلها من الحجز وتظهر في "شغالة دلوقتي".'),
            Field::text('name', 'الاسم بالإنجليزي')->required()->ltr(),
            Field::text('name_ar', 'الاسم بالعربي'),
            Field::text('cycle', 'رقم الـ Cycle')->ltr(),
            Field::select('theme', 'لون الكارت', self::THEMES),
            Field::date('start_date', 'تاريخ البداية')->help('فاضي للدفعات "قريبًا".'),
            Field::text('day', 'اليوم'),
            Field::text('time', 'الوقت'),
            Field::text('mode', 'المكان / النظام'),
            Field::text('instructor', 'المحاضر'),
            Field::text('seats_label', 'العدد المتاح')->placeholder('15 – 20 متدرب'),
            Field::textarea('requirements', 'المتطلبات', 2),
            Field::number('price', 'السعر (ج.م)')->section('السعر والمميزات'),
            Field::text('payment_plan', 'خطة الدفع'),
            Field::boolean('returning_discount', 'خصم 20% لطلاب سينيور السابقين'),
            Field::lines('perks', 'المميزات', 3),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر في الجدول')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الدفعة')->ltr(),
            Column::make('cycle', 'Cycle')->ltr(),
            Column::make('start_date', 'البداية')->date(),
            Column::make('status', 'الحالة')->badge(self::STATUSES),
            Column::make('price', 'السعر'),
            Column::make('is_active', 'ظاهر')->boolean(),
        ];
    }
}
