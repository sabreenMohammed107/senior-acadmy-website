<?php

use App\Models\Testimonial;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Three testimonials were copied from Mohammed Emam's in the dashboard: his text and his photo, under another name,
 * with a different screenshot each. Each row now says what its own screenshot says, without the borrowed photo.
 * Private WhatsApp messages go without the sender's name. The first one now points to a crop without the phone number.
 * A row changes only while it still holds the copied text, so a later fix from the dashboard survives.
 */
return new class extends Migration
{
    public function up(): void
    {
        $copied = Testimonial::where('name', 'Mohammed Emam')->value('text');
        if (! $copied) {
            return;
        }

        $fixes = [
            'Ahmed Aly' => [
                'name' => 'متدرب من تونس',
                'role' => 'رسالة على WhatsApp',
                'text' => 'أنا سعيد جدًا بالتعامل معاكم بجد والله. أنا جربت ناس تانية، وفي فرق كبير قوي في الـ quality وفي كل حاجة.',
                'screenshot' => 'assets/proof/wa-graduate-tunisia.jpg',
                'proof_url' => null,
                'source' => 'whatsapp',
            ],
            'Hossam Ashraf' => [
                'name' => 'Yousef Mohamed',
                'role' => 'تعليق في جروب DevOps Egypt',
                'text' => 'باشمهندس جمال أنا أعرفه من تانية جامعة، وعلى طول في تواصل معاه من ساعتها. وهو الشخص اللي ليه الفضل بعد ربنا سبحانه وتعالى إني أول ما اتخرجت اشتغلت في الـ DevOps. فروح وانت مطمّن.',
                'source' => 'facebook',
                'type' => 'instructor',
            ],
            'NAbil Mahmod' => [
                'name' => 'متدرب في ورشة Senior DevOps',
                'role' => 'رسالة في جروب الورشة على WhatsApp',
                'text' => 'والله مبسوط جدًا بالـ workshop مع حضرتك، كفاية إنك اديتني أمل شوية بعد ما دخلت 20 interview في السنتين واترفضت.',
                'source' => 'whatsapp',
            ],
        ];

        foreach ($fixes as $name => $values) {
            Testimonial::where('name', $name)->where('text', $copied)->get()
                ->each(fn (Testimonial $t) => $t->update($values + ['photo' => null]));
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
