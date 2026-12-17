<?php

namespace App\Support;

/**
 * The scholarships run with EFE-Egypt (/scholarships): the tracks, the questions and the settings of the page.
 * The texts of the page are in its view; what changes between cohorts (is the page on, which track takes
 * applications, the fees, the WhatsApp number) is edited under الإعدادات ← منحة EFE-Egypt.
 */
class Scholarships
{
    /** The page's name in the menu, the footer and the breadcrumbs. */
    public const NAME = 'منحة EFE-Egypt';

    /** track key => what the page, the form and the inbox show. "open" is the admin setting scholarships.open_{key}. */
    public const TRACKS = [
        'devops' => [
            'name' => 'DevOps Engineer',
            'short' => 'DevOps',
            'icon' => 'infinity',
            'pitch' => 'من أول أمر في Linux لحد Pipeline كاملة بتبني وتنشر لوحدها. شغل عملي كل يوم في المعمل، ومشاريع حقيقية تحطها في الـ CV.',
            'facts' => ['8 أسابيع', '320 ساعة', '15 مشروع عملي', '25 مكان: 50% بنات و 50% شباب'],
            'iso' => 'P8W',
            'tools' => ['git.svg' => 'Git', 'docker.svg' => 'Docker', 'jenkins.svg' => 'Jenkins', 'gitlab.svg' => 'GitLab CI', 'ansible.svg' => 'Ansible', 'terraform.svg' => 'Terraform', 'openshift.svg' => 'Red Hat OpenShift', 'aws.svg' => 'AWS'],
            'weeks' => [
                ['أسبوعين', 'Git و Docker و Jenkins و GitLab CI و Ansible و Terraform'],
                ['أسبوع', 'OpenShift (محتوى DO180 و DO280)'],
                ['أسبوع', 'AWS: محتوى Cloud Practitioner و Solutions Architect'],
                ['أسبوعين', 'ورشة المشاريع: 15 مشروع'],
                ['أسبوعين', 'مهارات شخصية و CV وإنترفيوهات'],
            ],
            'need' => 'معرفة كويسة بـ Linux وأساسيات برمجة، ويفضل Python.',
            'jobs' => 'DevOps Engineer · SRE · Cloud Engineer · Infrastructure Engineer',
            'who' => 'م. جمال محمد و م. عبد الرحمن أحمد',
            'where' => 'مقر Senior Academy في مدينة نصر',
        ],
        'flutter' => [
            'name' => 'Agentic AI Flutter Full Stack Mobile Apps',
            'lines' => ['Agentic AI', 'Flutter Full Stack Mobile Apps'],
            'short' => 'Flutter',
            'icon' => 'rocket',
            'pitch' => 'تبني تطبيق موبايل كامل بإيدك: الشاشات بـ Flutter، ووراها Backend كامل: REST APIs وقاعدة بيانات. وتطلع بأكتر من 10 مشاريع على GitHub باسمك.',
            'facts' => ['8 أسابيع', '320 ساعة', '25 مكان: 50% بنات و 50% شباب'],
            'iso' => 'P8W',
            'tools' => ['flutter.svg' => 'Flutter', 'dart.svg' => 'Dart', 'mysql.svg' => 'MySQL', 'figma.svg' => 'Figma', 'androidstudio.svg' => 'Android Studio', 'git.svg' => 'Git', 'github.svg' => 'GitHub'],
            'weeks' => [
                ['الأسبوع 1', 'Dart و Git: أساس اللغة والشغل في فريق'],
                ['الأسبوع 2', 'واجهات Flutter: من تصميم Figma لتطبيق شغال'],
                ['الأسبوع 3', 'أساسيات الـ Backend: تصميم قواعد البيانات و SQL وأول API'],
                ['الأسبوع 4', 'REST APIs كاملة: تسجيل دخول وصلاحيات وحماية وتوثيق، ونشر على سيرفر'],
                ['الأسبوع 5', 'الربط: Bloc و Dio والإشعارات والخرائط، لحد Google Play'],
                ['الأسبوع 6', 'مشاريع كاملة ومشروع التخرج مع فريقك'],
                ['أسبوع 7 و 8', 'مهارات شخصية و CV وإنترفيوهات'],
            ],
            'need' => 'أساسيات برمجة بأي لغة (في اختبار قبل القبول)، ولابتوب يشغّل Android Studio، ويفضل رامات 16 جيجا.',
            'jobs' => 'Flutter Developer · Mobile App Developer · Junior Full Stack · Backend / API Developer',
            'who' => 'م. أمير محمد',
            'where' => 'مقر EFE-Egypt في سيتي سنتر ألماظة',
        ],
        'sysadmin' => [
            'name' => 'System Administration & Cloud',
            'short' => 'SysAdmin & Cloud',
            'icon' => 'layers',
            'pitch' => 'السيرفرات والشبكات اللي كل شركة محتاجة حد يشغّلها. من Active Directory لحد Azure.',
            'facts' => ['7 أسابيع', '280 ساعة'],
            'iso' => 'P7W',
            'tools' => [],
            'weeks' => [
                ['أسبوع', 'الشبكات (Network+) والـ Virtualization'],
                ['أسبوع', 'Red Hat Linux'],
                ['أسبوعين', 'Windows Server و Active Directory'],
                ['أسبوع', 'Microsoft Azure (محتوى AZ-104)'],
                ['أسبوعين', 'مهارات شخصية و CV وإنترفيوهات'],
            ],
            'need' => 'أساسيات كمبيوتر وشبكات، واستعداد تتعلم من الأول.',
            'jobs' => 'System Administrator · IT Support · Cloud Administrator · Infrastructure Engineer',
            'who' => 'م. عزت علي، ومعاه م. عمر حسن',
        ],
    ];

    /** The track the form lists first and picks by default, when it is listed. */
    public const FORM_FIRST = 'flutter';

    /** The page is off until it is switched on in the settings; a signed-in admin can always open it. */
    public static function published(): bool
    {
        return (bool) setting('scholarships.published', false);
    }

    public static function isOpen(string $track): bool
    {
        return isset(self::TRACKS[$track]) && (bool) setting('scholarships.open_'.$track, false);
    }

    /**
     * The tracks the page shows and the form takes, in their order: the open ones. A closed track is not on the page;
     * with all of them closed, the page takes interest in the next cohort of each.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function listed(): array
    {
        return array_filter(self::TRACKS, self::isOpen(...), ARRAY_FILTER_USE_KEY) ?: self::TRACKS;
    }

    /**
     * What the form offers: each listed track alone, FORM_FIRST first, and, when two or more take applications, each
     * pair in both orders (the first one has the priority). The first choice is the one the form picks by default.
     *
     * @return array<string, array{tracks: list<string>, label: string, note: string}> value of the choice => what it means
     */
    public static function choices(): array
    {
        $choices = [];
        $listed = self::listed();
        if (isset($listed[self::FORM_FIRST])) {
            $listed = [self::FORM_FIRST => $listed[self::FORM_FIRST]] + $listed;
        }
        foreach ($listed as $key => $t) {
            $choices[$key] = ['tracks' => [$key], 'label' => $t['name'], 'note' => self::isOpen($key) ? 'المنحة دي بس' : 'الدفعة الجاية'];
        }
        $open = array_filter(array_keys(self::listed()), self::isOpen(...)); // the pairs keep the tracks' own order
        foreach ($open as $a) {
            foreach (array_diff($open, [$a]) as $b) {
                [$first, $second] = [self::TRACKS[$a]['short'], self::TRACKS[$b]['short']];
                $choices["{$a}+{$b}"] = ['tracks' => [$a, $b], 'label' => "الاختيار الأساسي: {$first} - الاختيار الاحتياطي: {$second}", 'note' => 'المنحتين'];
            }
        }

        return $choices;
    }

    /** "DevOps و Flutter": the names of the listed tracks, for the titles. */
    public static function names(): string
    {
        return implode(' و ', array_column(self::listed(), 'short'));
    }

    public static function adminFee(): int
    {
        return (int) setting('scholarships.admin_fee', 300);
    }

    public static function deposit(): int
    {
        return (int) setting('scholarships.deposit', 1000);
    }

    /** The scholarships have their own WhatsApp number, not the academy's. */
    public static function whatsapp(?string $track = null): string
    {
        $about = $track ? 'منحة '.self::TRACKS[$track]['name'] : 'المنح المتاحة';
        $text = "السلام عليكم، وصلت لكم من صفحة منحة EFE-Egypt على موقع Senior Academy. ممكن تفاصيل {$about} وخطوات التقديم؟";

        return 'https://wa.me/'.self::whatsappNumber().'?text='.rawurlencode($text);
    }

    public static function whatsappNumber(): string
    {
        return preg_replace('/\D+/', '', (string) setting('scholarships.whatsapp', '+201038680905'));
    }

    /** @return list<array{0: string, 1: string}> question => answer, on the page and in its FAQPage data */
    public static function faq(): array
    {
        $fee = number_format(self::adminFee());
        $deposit = number_format(self::deposit());

        return [
            ['المنحة مجانية فعلًا؟', "تكلفة التدريب نفسها ممولة بالكامل، ومش بتدفع فيها حاجة. اللي بتدفعه {$fee} جنيه رسوم إدارية مش بترجع، و{$deposit} جنيه تأمين جدية بيرجعلك في آخر المنحة لو التزمت بالحضور والشروط لحد النهاية."],
            ['لازم أكون خريج حاسبات أو هندسة؟', 'المنحة لخريجي الحاسبات والهندسة والاتصالات أو أي تخصص تقني مكافئ. لو تخصصك قريب ومش متأكد، ابعتلنا على واتساب قبل ما تقدّم.'],
            ['ينفع أقدّم وأنا شغال؟', 'لأ. المنحة مخصصة لشباب الخريجين اللي لسه ما اشتغلوش. والمواعيد من الأحد للخميس، من 9 الصبح لـ 5 العصر، حضوري في المقر في مدينة نصر أو ألماظة.'],
            ['التدريب أونلاين؟', 'لأ، الحضور في المقر: منحة DevOps في مقر Senior Academy في مدينة نصر، ومنحة Flutter في مقر EFE-Egypt في سيتي سنتر ألماظة. علشان كده لازم تكون ساكن في القاهرة الكبرى، أو تقدر تاخد سكن في القاهرة طول المنحة.'],
            ['هتوظفوني بعد المنحة؟', 'أثناء المنحة وبعدها لمدة 6 شهور، بنساعدك بشكل كامل إنك تاخد أول وظيفة ليك في الشركة المناسبة لقدراتك. وكمان بتحضر Job Fair تتعرف فيه على الشركات وتتواصل معاها، وممكن يكون ليك فرصة شغل مناسبة معاهم.'],
            ['قدّمت، إيه اللي هيحصل بعد كده؟', 'بنراجع طلبك الأول. لو مناسب بنكلمك على الموبايل أو واتساب علشان اختبار تقني حوالي نص ساعة، ومقابلة تقنية ومقابلة إنجليزي، وبعدها النتيجة.'],
            ['ينفع أقدّم على أكتر من منحة؟', 'أيوه، متاح تقدّم على المنحتين، بس ممكن تتقبل في واحدة بس فيهم. ما ينفعش تتقبل في المنحتين.'],
            ['فيه ملتقى توظيف بعد المنحة؟', 'أيوه أكيد، فيه ملتقى توظيف تتعرف فيه على الشركات وتتواصل معاها، وممكن يكون ليك فرصة شغل مناسبة معاهم.'],
        ];
    }

    /** @return array<string, array<string, mixed>> the page's JSON-LD */
    public static function schema(): array
    {
        $url = url('/scholarships');
        $programs = [];
        foreach (self::listed() as $key => $t) {
            $programs['program-'.$key.'-ld'] = [
                '@context' => 'https://schema.org',
                '@type' => 'EducationalOccupationalProgram',
                'name' => 'منحة '.$t['name'],
                'description' => $t['pitch'],
                'url' => $url.'#'.$key,
                'timeToComplete' => $t['iso'],
                'educationalProgramMode' => 'full-time',
                'programPrerequisites' => $t['need'],
                'provider' => ['@type' => 'EducationalOrganization', '@id' => url('/').'#org', 'name' => Seo::siteName(), 'url' => url('/')],
                'funder' => ['@type' => 'Organization', 'name' => 'EFE-Egypt', 'alternateName' => 'Education For Employment - Egypt'],
            ];
        }

        return $programs + [
            'faqLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $q) => [
                    '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
                ], self::faq()),
            ],
            'crumbsLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => self::NAME, 'item' => $url],
                ],
            ],
        ];
    }
}
