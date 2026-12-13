<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * The scholarships page with EFE Egypt (/scholarships), edited under الإعدادات ← منحة EFE Egypt.
 * It comes switched off. Switching it on adds it to the menu and the sitemap.
 */
return new class extends Migration
{
    public const ROWS = [
        ['published', '0', 'boolean', 'الصفحة شغالة للزوار (لو مقفولة: الأدمن بس يقدر يفتحها، ومش بتظهر في القائمة ولا في الـ sitemap)'],
        ['open_flutter', '1', 'boolean', 'التقديم مفتوح: Full Stack Flutter'],
        ['open_devops', '0', 'boolean', 'التقديم مفتوح: DevOps (لو مقفول: تسجيل اهتمام للدفعة الجاية)'],
        ['open_sysadmin', '0', 'boolean', 'التقديم مفتوح: System Administration & Cloud (لو مقفول: تسجيل اهتمام للدفعة الجاية)'],
        ['notice', '', 'text', 'سطر تنبيه فوق الفورم (مثلًا: التقديم لحد يوم كذا). فاضي = مش بيظهر'],
        ['admin_fee', '300', 'number', 'الرسوم الإدارية بالجنيه (مش بترجع)'],
        ['deposit', '1000', 'number', 'تأمين الجدية بالجنيه (بيرجع في الآخر)'],
        ['whatsapp', '+201038680905', 'text', 'رقم واتساب المنح (غير رقم الأكاديمية)'],
    ];

    public function up(): void
    {
        foreach (self::ROWS as $i => [$key, $value, $type, $label]) {
            Setting::firstOrCreate(['group' => 'scholarships', 'key' => $key], compact('value', 'type', 'label') + ['sort_order' => $i + 1]);
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Setting::where('group', 'scholarships')->delete();
    }
};
