<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Edits the key-value settings one group at a time. The form field for each
 * setting comes from its type; JSON settings get an editor that matches the shape
 * of their value (list of lines, list of objects, or key => value pairs).
 */
class SettingsController extends Controller
{
    public const GROUPS = [
        'general' => 'عام',
        'navigation' => 'القوائم',
        'hero' => 'الهيرو (الرئيسية)',
        'home' => 'أقسام الرئيسية',
        'contact' => 'بيانات التواصل',
        'social' => 'السوشيال ميديا',
        'footer' => 'الفوتر والنشرة',
        'schedule' => 'جدول الدفعات',
        'about' => 'صفحة من نحن',
        'testimonials' => 'صفحة الآراء',
        'scholarships' => 'منحة EFE-Egypt',
        'forms' => 'اختيارات الفورمز',
        'seo' => 'التتبع (Analytics)',
    ];

    public function edit(?string $group = null): View
    {
        $groups = static::groups();
        $group ??= array_key_first($groups);
        abort_unless(isset($groups[$group]), 404);

        $settings = Setting::where('group', $group)->orderBy('sort_order')->get();
        $fields = $settings->map(fn (Setting $s) => [$s, static::field($s)]);

        return view('admin.settings', compact('groups', 'group', 'fields'));
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        abort_unless(isset(static::groups()[$group]), 404);
        $settings = Setting::where('group', $group)->get();

        $rules = [];
        $names = [];
        foreach ($settings as $setting) {
            $field = static::field($setting);
            $rules += $field->validationRules();
            $names[$field->inputName()] = $setting->label ?? $setting->key;
        }
        $request->validate($rules, [], $names);

        foreach ($settings as $setting) {
            $field = static::field($setting);
            $value = $field->valueFromRequest($request, null, $setting->value);
            if ($value === Field::KEEP) {
                continue;
            }
            $setting->value = match (true) {
                $setting->type === 'json' => json_encode($value ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                $setting->type === 'boolean' => $value ? '1' : '0',
                default => $value,
            };
            $setting->save();
        }
        Cache::forget(Setting::CACHE_KEY);

        return redirect()->route('admin.settings.edit', $group)->with('status', 'اتحفظت الإعدادات.');
    }

    /** Groups that exist in the table, with Arabic titles where known. */
    public static function groups(): array
    {
        $existing = Setting::query()->distinct()->orderBy('group')->pluck('group')->all();

        return collect(static::GROUPS)->only($existing)
            ->merge(collect($existing)->diff(array_keys(static::GROUPS))->mapWithKeys(fn ($g) => [$g => $g]))
            ->all();
    }

    public static function field(Setting $setting): Field
    {
        $name = 's_'.$setting->id;
        $label = $setting->label ?? $setting->key;

        $field = match ($setting->type) {
            'textarea' => Field::textarea($name, $label, 3),
            'html' => Field::html($name, $label, 3)->help('مسموح بـ HTML بسيط زي <em> و <b> و <bdi>.'),
            'url' => Field::url($name, $label),
            'number' => Field::number($name, $label),
            'boolean' => Field::boolean($name, $label),
            'image' => Field::image($name, $label, 'settings'),
            'file' => Field::file($name, $label, 'settings'),
            'json' => static::jsonField($name, $label, $setting->typedValue()),
            default => Field::text($name, $label),
        };

        return $field->help($field->help ?? ($setting->group.'.'.$setting->key));
    }

    protected static function jsonField(string $name, string $label, mixed $value): Field
    {
        $value = (array) $value;

        if ($value === [] || array_is_list($value) && collect($value)->every(fn ($v) => is_scalar($v))) {
            return Field::lines($name, $label)->help('كل عنصر في سطر.');
        }

        if (array_is_list($value)) {
            $keys = collect($value)->flatMap(fn ($row) => array_keys((array) $row))->unique()->values();

            return Field::repeater($name, $label, $keys->map(fn ($k) => static::subfield($k))->all());
        }

        return Field::keyValue($name, $label);
    }

    /** Arabic labels for the keys used inside list settings. */
    public const KEY_LABELS = [
        'label' => 'النص',
        'url' => 'الرابط',
        'key' => 'المفتاح',
        'icon' => 'الأيقونة',
        'value' => 'القيمة',
        'course' => 'الكورس',
        'tag' => 'الشارة',
        'promise' => 'الوعد',
        'lead' => 'الوصف',
        'cta' => 'نص الزرار',
        'certs_title' => 'عنوان الشهادات',
        'certs_kicker' => 'تمهيد الشهادات',
        'arch_title' => 'عنوان المعمارية',
    ];

    protected static function subfield(string $key): Field
    {
        $label = static::KEY_LABELS[$key] ?? $key;

        return match ($key) {
            'course' => Field::select($key, $label, Course::orderBy('sort_order')->pluck('title', 'slug')->all()),
            'icon' => Field::text($key, $label)->ltr()->suggestions(Registry::siteIcons()),
            'url', 'key', 'value' => Field::text($key, $label)->ltr(),
            default => Field::text($key, $label),
        };
    }

    /** The current value of a setting in the shape its form field expects. */
    public static function formValue(Setting $setting, Field $field): mixed
    {
        return $field->toForm($setting->typedValue());
    }
}
