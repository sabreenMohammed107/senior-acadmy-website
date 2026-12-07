<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

/* HTI partnership block on docs/about.html. */
class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        Partner::updateOrCreate(['name' => 'HTI'], [
            'full_name' => 'المعهد التكنولوجي العالي – HTI',
            'badge' => 'شريكنا من 2014',
            'since_year' => 2014,
            'logo' => null,
            'highlights' => [
                ['value' => '+35', 'label' => 'جروب خاص'],
                ['value' => '+600', 'label' => 'طالب'],
                ['value' => '19', 'label' => 'جروب في صيف 2022 وحده'],
            ],
            'cta_title' => 'عايز تدرّب فريق شركتك أو طلبة جامعتك؟',
            'cta_text' => 'زي ما بنعمل مع HTI من 2014، بنعمل برامج خاصة على مقاس فريقك: المحتوى، والمواعيد، والمكان.',
            'sort_order' => 1,
        ]);
    }
}
