<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Seeder;

/*
 * Numbers exactly as shown in docs/index.html and docs/about.html. Some differ between
 * pages on purpose of the source (e.g. +12 companies on home, +13 on about); kept as-is.
 */
class StatSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'home_hero' => [
                ['6', 'مسارات ودبلومات'],
                ['+12', 'شركة دربنا فرقها'],
                ['Labs', 'على بنية حقيقية'],
                ['+14', 'سنة خبرة م. جمال'],
            ],
            'home_band' => [
                ['+2,500', 'متدرب في مسارات DevOps و Cloud'],
                ['+12', 'شركة دربنا فرقها'],
                ['+18K', 'ساعة labs عملية'],
                ['85%', 'اشتغلوا خلال 6 شهور'],
                ['4.9', 'متوسط تقييم الطلاب'],
            ],
            'home_band_2' => [
                ['19', 'مرحلة في دبلومة DevOps 2026'],
                ['6', 'مشاريع نهائية في الدبلومة'],
                ['+120', 'فيدباك موثق على فيسبوك'],
                ['2014', 'أول دبلومة Linux عندنا'],
                ['2020', 'أول دبلومة DevOps عندنا'],
            ],
            'about_hero' => [
                ['13', 'سنة تدريب من 2013'],
                ['+15,600', 'متدرب عدّوا علينا'],
                ['+600', 'جروب تدريب'],
            ],
            'about_timeline' => [
                ['+2,500', 'متدرب في DevOps والـ Cloud'],
                ['+65', 'مجموعة تدريب'],
                ['+13', 'شركة درّبنا تيماتها'],
            ],
            'about_numbers' => [
                ['+15,600', 'متدرب من 2013 لحد النهارده'],
                ['+600', 'جروب تدريب'],
                ['+40', 'كورس وتراك، من Java وOracle لحد Kubernetes'],
                ['8 / 10', 'من متدربينا النهارده شغالين فعلًا', 'hot'],
                ['+40', 'جامعة ومعهد طلابنا جايين منها'],
                ['24', 'دولة اتعلّم منها متدربين معانا'],
                ['+2,500', 'متدرب في DevOps وCloud في أكتر من 65 مجموعة'],
                ['+600', 'طالب من HTI في أكتر من 35 جروب'],
            ],
            'about_returning' => [
                ['+600', 'متدرب رجعوا لنا ياخدوا كورس تاني وتالت', 'big'],
                ['+100', 'خدوا معانا 3 كورسات أو أكتر'],
                ['5', 'كورسات لمتدرب واحد… وده الرقم القياسي'],
                ['+150', 'طلعوا سلّم DevOps خطوة بخطوة'],
            ],
            // share of trainees already employed when they enrolled; "hi" bars are highlighted
            'employment_chart' => [
                ['14%', '2022'],
                ['22%', '2023'],
                ['80%', '2024', 'hi'],
                ['88%', '2025', 'hi'],
                ['80%', '2026', 'hi'],
            ],
        ];

        foreach ($groups as $group => $rows) {
            foreach ($rows as $i => $row) {
                Stat::updateOrCreate(
                    ['group' => $group, 'sort_order' => $i + 1],
                    ['value' => $row[0], 'label' => $row[1], 'note' => $row[2] ?? null],
                );
            }
        }
    }
}
