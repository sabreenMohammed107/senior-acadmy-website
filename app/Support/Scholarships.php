<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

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

    /** The Google Form that takes applications besides the form on the page. */
    public const GOOGLE_FORM = 'https://forms.gle/Sd6NCX2PTk5wa7UF7';

    /** The number for the paid courses, which are not part of the scholarships. */
    public const COURSES_PHONE = '01090873748';

    /**
     * The questions on the page, in groups. Answers are plain text: a line break starts a new line,
     * a link is written as its URL, and the page wraps English words with faqHtml().
     *
     * @return list<array{0: string, 1: list<array{0: string, 1: string}>}> group => [question, answer]
     */
    public static function faqGroups(): array
    {
        $fee = number_format(self::adminFee());
        $deposit = number_format(self::deposit());
        $wa = self::whatsappNumber();
        $waLocal = str_starts_with($wa, '20') ? '0'.substr($wa, 2) : $wa;

        return [
            ['عن المنحة', [
                ['إيه المنح المتاحة؟', "منحتين ممولتين بالكامل من EFE-Egypt مع Senior Academy:\nالمنحة الأولى: DevOps & Cloud Engineer، وفيها DevOps Engineer Track، و AWS Cloud، و OpenShift، ومشاريع عملية Workshop، و Soft Skills.\nالمنحة التانية: Agentic AI: Flutter Full Stack Mobile Developer، وفيها Flutter & Dart، و Backend APIs بـ Node.js، و AI Agents، ومشروع تخرج، و Soft Skills."],
                ['المنحة مجانية؟', "المنحة ممولة بالكامل من EFE-Egypt، واللي عليك بس:\n• {$fee} جنيه رسوم إدارية (مش بترجع).\n• {$deposit} جنيه مبلغ التزام، بيرجعلك كامل في آخر المنحة لو التزمت لحد مشروع التخرج.\nيعني لو التزمت، المنحة كلها هتكلفك {$fee} جنيه بس."],
                ['مدتها قد إيه ومواعيدها إيه؟', '8 أسابيع متواصلة (320 ساعة)، من الأحد للخميس من 9 الصبح لـ 5 المغرب، حضوري.'],
                ['هتبدأ إمتى؟', 'خلال شهر يناير 2027 أول ما عدد المقبولين يكمل. مفيش تاريخ محدد، وممكن تبدأ في أي أسبوع من يناير.'],
                ['فين مكان المنحة؟', 'منحة DevOps في مدينة نصر (مقر Senior Academy)، ومنحة Flutter في سيتي سنتر ألماظة (مقر EFE-Egypt).'],
                ['فيه لبس معين؟', 'أيوه، الحضور بالزي الرسمي (Formal) للشباب والبنات.'],
                ['عدد المقاعد كام؟', '25 مقعد لكل منحة (50 في الإجمالي)، متقسمين 50% شباب و50% بنات، فـ فرص البنات كبيرة.'],
                ['مين المحاضرين؟', "Flutter: م. أمير محمد و م. عمار عجيزة.\nDevOps & Cloud: م. جمال محمد و م. عبد الرحمن أحمد."],
            ]],
            ['شروط التقديم', [
                ['مين يقدر يقدم؟', "• خريج هندسة حاسبات أو اتصالات، أو حاسبات ومعلومات، أو تخصص تقني مكافئ.\n• السن لحد 30 سنة.\n• موقف تجنيد واضح للشباب (خلّص التجنيد أو معاه تأجيل 3 سنين).\n• متفرغ بالكامل ومش شغال طول فترة المنحة.\n• ساكن في القاهرة أو الجيزة، أو هيسكن فيهم فترة المنحة.\n• معاه لابتوب شخصي بمواصفات مناسبة.\n• مصري الجنسية."],
                ['المنحة للخريجين بس؟ ينفع طلاب؟', 'للخريجين بس، ومش متاحة للطلاب.'],
                ['أنا خريج من سنين (مثلاً 2022)، ينفع أقدم؟', 'ينفع، الشرط الوحيد إن السن ميعديش 30 سنة.'],
                ['أنا من كلية مش تقنية (آداب، علوم، تربية...)، ينفع؟', 'ينفع تقدم على منحة Flutter بس، لو عديت الانترفيو ومعاك أساسيات برمجة. منحة DevOps لازم كلية تقنية، ودي شروط المؤسسة الممولة.'],
                ['خريج نظم معلومات أو BIS، ينفع؟', 'أيوه، متاح تقدم في المنحتين وتدخل الانترفيو والامتحان.'],
                ['أنا شغال، ينفع أسيب الشغل أو آخد أجازة عشان المنحة؟', 'لأ. المنحة معمولة للخريجين اللي لسه مشتغلوش عشان يلاقوا أول شغل، مش لحد يسيب شغله. لو شغال تقدر تاخد كورسات Senior Academy المدفوعة، وهي من غير شروط وفي مواعيد تناسب الشغالين وممكن أونلاين.'],
                ['أنا ساكن برة القاهرة والجيزة (مثلاً القليوبية)؟', 'القاهرة وبنها وحلوان و6 أكتوبر والجيزة متاحين من غير ما تغير سكنك. غير كده تقدر تقدم برضه، بس لازم تكون مقيم في القاهرة أو الجيزة طول فترة المنحة (8 أسابيع).'],
                ['ينفع لغير المصريين؟', 'لأ، المنحة للمصريين بس.'],
            ]],
            ['التقديم والانترفيو', [
                ['أقدم إزاي؟', "من فورم التقديم اللي في الصفحة دي، أو من جوجل فورم:\n".self::GOOGLE_FORM."\nوفيه رقم واتساب للمنحة: {$waLocal}"],
                ['ينفع أقدم في المنحتين؟', 'أيوه، تقدر تقدم في الاتنين وتدخل انترفيوين مختلفين، بس لو اتقبلت هتكون في منحة واحدة بس.'],
                ['الاختيار بيتم إزاي؟', 'الأول بالشروط، واللي بتنطبق عليه الشروط بنكلمه عشان يدخل الانترفيو والامتحان.'],
                ['الانترفيو فين؟', 'في سيتي سنتر ألماظة (مقر EFE-Egypt). الانترفيوهات بدأت فعلاً ومستمرة لحد ما العدد يكمل.'],
                ['انترفيو DevOps بيسأل في إيه؟', 'أساسيات نتورك، وأساسيات لينكس، وأساسيات DevOps (Docker)، وأساسيات Cloud. أي معلومة زيادة عندك تبقى ميزة.'],
                ['انترفيو Flutter بيسأل في إيه؟', 'أساسيات البرمجة بشكل عام، والباك إند، ومهارات برمجة تطبيقات الموبايل.'],
                ['الانترفيو بالعربي ولا إنجليزي؟', 'الانترفيو التقني كله بالعربي، وفيه انترفيو إضافي بالإنجليزي بس مش تقني.'],
                ['الانترفيو إمتى بالظبط؟', 'الانترفيوهات شغالة حالياً ومستمرة لحد ما العدد يكمل. اللي اتقبل في التسجيل وانطبقت عليه الشروط بيتم التواصل معاه برسالة خاصة.'],
            ]],
            ['الحضور والغياب', [
                ['عندي امتحانات ماجستير في يناير، أعمل إيه؟', 'تقدر تقدم عادي. لو اتقبلت ممكن يتعمل استثناء غياب لأيام الامتحانات، مفيش مشكلة في كده.'],
            ]],
            ['التوظيف بعد المنحة', [
                ['فيه توظيف مضمون بعد المنحة؟', 'مفيش توظيف مضمون، بس فيه فريق من Senior Academy وفريق من EFE-Egypt بيساعدوا في توظيف الخريجين لمدة من 6 لـ 9 شهور بعد المنحة، وفيه كمان ملتقى توظيفي بعد ما المنحة تخلص.'],
                ['فيه Job Fair؟', 'أيوه، فيه Job Fair بعد المنحة.'],
                ['إيه نتايج الدفعات اللي فاتت؟', 'خرّجنا 4 دفعات (101 متدرب)، اتوظف منهم 63 في شركات كبيرة ومتوسطة جوه وبرة مصر، وفيه منهم اللي اتنقل بين 3 شركات. وكتير منهم لقوا شغل لوحدهم.'],
            ]],
            ['الكورسات المدفوعة', [
                ['لو الشروط ماتطبقتش عليا، أقدر أدخل المنحة حتى لو بمبلغ زيادة؟', 'الكورسات المدفوعة منفصلة عن المنحة، وتقدر تتواصل بخصوصها على '.self::COURSES_PHONE.'. بس هتكون بأسعار Senior Academy الرسمية، مش بزيادة بسيطة عن مبلغ المنحة.'],
            ]],
        ];
    }

    /** @return list<array{0: string, 1: string}> every question => answer, in order, for the FAQPage data */
    public static function faq(): array
    {
        return array_merge(...array_map(fn (array $group) => $group[1], self::faqGroups()));
    }

    /**
     * A question or answer as HTML: escaped, line breaks kept, URLs as links, and English runs in
     * <bdi> so they keep their order inside the Arabic line.
     */
    public static function faqHtml(string $text): HtmlString
    {
        // Odd parts are the URLs and English runs the pattern captured, even parts the text between them.
        $parts = preg_split('~(https?://\S+|[A-Za-z][A-Za-z0-9&.:/+\- ]*[A-Za-z0-9]|[A-Za-z])~u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        $html = '';
        foreach ($parts as $i => $part) {
            $html .= match (true) {
                $i % 2 === 0 => e($part),
                str_starts_with($part, 'http') => '<a href="'.e($part).'" target="_blank" rel="noopener"><bdi>'.e($part).'</bdi></a>',
                default => '<bdi>'.e($part).'</bdi>',
            };
        }

        return new HtmlString(nl2br($html, false));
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
