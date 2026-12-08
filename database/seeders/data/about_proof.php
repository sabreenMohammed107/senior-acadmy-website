<?php

/*
 * "من نحن" content that comes with proof: public feedback with its screenshot, polls and certificates. Screenshots live in public/assets/proof/.
 * Used by SettingsSeeder, GallerySeeder and the 2026_12_14 migration. Source notes: docs/about-page-proof-analysis.md.
 */

$oldCompanies = ['Vodafone', 'Orange', 'Etisalat', 'WE', 'Huawei', 'Microsoft', 'IBM', 'Ericsson', 'Nokia', 'Valeo', 'Raya', 'البنك الأهلي المصري'];
$oldAlumniText = '8 من كل 10 متدربين عندنا النهارده شغالين فعلًا: في شركات اتصالات وبنوك وتكنولوجيا وبترول، جوه مصر وبراها.';

return [
    // [key, value, type, label]: new "about" settings.
    'settings' => [
        ['proof_eyebrow', 'مش كلامنا… كلامهم', 'text', 'الآراء: العنوان الصغير'],
        ['proof_title', 'آراء منشورة علني، وجنب كل رأي الأصل بتاعه', 'text', 'الآراء: العنوان'],
        ['proof_text', 'كل رأي هنا اتكتب علني على LinkedIn أو Facebook (أغلبها في جروب DevOps Egypt). دوس على "شوف الأصل" وهتلاقي الـ screenshot زي ما هو.', 'textarea', 'الآراء: الوصف'],
        ['quotes', [
            ['name' => 'Marc Anwer', 'meta' => 'Monitoring Administration Expert · Orange Business Services', 'text' => 'Honestly, you are truly the most wonderful instructor I\'ve ever had. I\'ve learned so much from you, and your way of teaching has made a real difference for me.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-marc-anwer.jpg'],
            ['name' => 'Mostafa Ashraf', 'meta' => 'IoT Engineer | DevOps Engineer', 'text' => 'الكورس كان مليء بالمعلومات القيمة، ونادرًا لما ألاقي حد يشرح المعلومة بطريقة بسيطة وكمان يقول أصل المعلومة دي إيه وإيه سبب وجودها… وبكده الواحد بيكون فاهم بجد، مش مجرد بينفّذ خطوات.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-mostafa-ashraf.jpg'],
            ['name' => 'Mohamed Hosny', 'meta' => 'System Administrator', 'text' => 'من أفضل المدربين في DevOps في العالم العربي.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-mohamed-hosny.jpg'],
            ['name' => 'Mostafa Gomaa', 'meta' => 'جروب DevOps Egypt', 'text' => 'شهادة لله، انت من أفضل الناس في Linux والـ DevOps في الوطن العربي.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mostafa-gomaa.jpg'],
            ['name' => 'El.Rayes', 'meta' => 'رد على سؤال في جروب DevOps Egypt', 'text' => 'بشمهندس جمال محمد ممتاز الحقيقة، ربنا يباركله على علمه بجد.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-elrayes.jpg'],
            ['name' => 'Abdallah Assaker', 'meta' => 'ITIan · .NET Developer', 'text' => 'Thank you, Eng. Gamal. I truly appreciate your guidance and support throughout the journey.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-abdallah-assaker.jpg'],
            ['name' => 'Sami Hajji', 'meta' => 'من فلسطين', 'text' => 'من أفضل الحسابات التي أتابعها وأنفعها!', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-sami-hajji.jpg'],
            ['name' => 'Amr Adel', 'meta' => 'BSS/CBS Configuration Engineer · Huawei', 'text' => 'حضرتك واحد من الناس اللي نوّرت الطريق لناس كتير في المجال، وحقيقي والله شرحك وتبسيطك للأمور بيخلينا مستمتعين بالتعلم من حضرتك. شكرًا ليك على المجهود الاستثنائي.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-amr-adel.jpg'],
            ['name' => 'Mohammed Emam', 'meta' => 'تعليق على صفحة Senior Steps', 'text' => 'الدبلومة ممتازة والمحاضر فوق الممتاز، أستاذي المهندس جمال المحترم، والسنتر Senior Steps ناس غاية في الأدب والاحترام. أنصحكم لمن أراد تعلم DevOps أو حتى OpenShift.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mohammed-emam.jpg'],
            ['name' => 'Sameh Emam', 'meta' => 'تعليق على صفحة Senior Steps', 'text' => 'الناس دي قمة في الأدب والاحترام والالتزام، وعلى رأسهم مهندس جمال قائد المسيرة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-sameh-emam.jpg'],
            ['name' => 'Kareem Hendawy', 'meta' => 'تعليق على Facebook', 'text' => 'من الآخر خليك مع م. جمال في Senior، يكفي إن يكون معاك محاضر فاهم وإجاباته حاضرة. وللعلم الموضوع مش هيقف على الكورس، لأنك فيما بعد هتحتاجه وهتلاقيه.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-kareem-hendawy.jpg'],
            ['name' => 'Mohamed Fathallah', 'meta' => 'تعليق على Facebook', 'text' => 'سينيور ناس محترمين ومنظمين جدًا جدًا ومتعاونين. مهندس جمال ما شاء الله عليه، شرحه فوق الممتاز. هتستفيد جدًا وهتفرق معاك في الكاريير بتاعك إن شاء الله، بس الأهم الالتزام بالتاسكات المطلوبة والمذاكرة دايمًا.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mohamed-fathallah.jpg'],
            ['name' => 'Hussam Mahmoud El-Maghraby', 'meta' => 'جروب DevOps Egypt', 'text' => 'كورس جميل وسهل والـ instructor ممتاز: شرح مستفيض وتجارب، وبيخلي الناس كلها تتفاعل معاه. وفي سيشن منفصلة للـ Labs ومهندس تاني بيشتغل معاك فيها، غير إن بيعملوا جروب الناس بتسأل فيها كل حاجة وبيجاوبوا عليها.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-hussam-elmaghraby.jpg'],
            ['name' => 'Mina Sameh', 'meta' => 'جروب DevOps Egypt', 'text' => 'بشمهندس جمال ممتاز جدًا في الشرح والتأسيس، بيبقى سلس أوي. بس في الآخر الشغل انت واجتهادك، لأنه مش مجرد كورس: شغلك والمشاريع اللي بتعملها هي اللي بتاخد عن طريقها الخبرة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mina-sameh.jpg'],
            ['name' => 'Momo Scra', 'meta' => 'جروب DevOps Egypt', 'text' => 'بالنسبالي الوقت كان كبير، بس صراحة باشمهندس جمال بيشرح بتعمق كبير، وكل موضوع بتبقى فاهم تفاصيله بشكل كويس أوي.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-momo-scra.jpg'],
            ['name' => 'Anonymous member', 'meta' => 'جروب DevOps Egypt', 'text' => 'لازم تذاكر كتير جدًا مع نفسك بصراحة، بس هو شاطر جدًا وهيوصّلك المعلومة ويفهمك ليه أصلًا اختراع التول دي.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-anon-853.jpg'],
            ['name' => 'TalentedFalcon9705', 'meta' => 'جروب DevOps Egypt', 'text' => 'م. جمال محمد أفضل حد بيبسّط لك المعلومة ويرتب لك تدريبك، بس لازم تذاكر كتير معاه في نفس الوقت.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-talentedfalcon.jpg'],
            ['name' => 'Ahmed Ehab', 'meta' => 'جروب DevOps Egypt', 'text' => 'أنا أخدت مع Senior Steps والصراحة الكورس قوي أوي وحلو أوي، وكان أول خطوة عشان أعرف أذاكر بعد كده لوحدي بسهولة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-ahmed-ehab.jpg'],
            ['name' => 'Mo Sa', 'meta' => 'تعليق على Facebook', 'text' => 'باشمهندس جمال ربنا يباركله: شرح فوق الممتاز وأسلوب سلس جدًا، وتكاليف الكورس بالنسبة للشركات التانية ممتازة جدًا جدًا.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mo-sa.jpg'],
            ['name' => 'محمد السيد', 'meta' => 'تعليق على Facebook', 'text' => 'ريكوميند بشدة: المكان كويس وشرح بشمهندس جمال سلس والمحتوى العلمي تقيل. هتستفيد جدًا عامةً من التجربة، والـ labs مفيدة جدًا.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mohamed-elsayed.jpg'],
            ['name' => 'Kareem M. Loulah', 'meta' => 'تعليق على Facebook', 'text' => 'المكان كويس جدًا وهتستفيد، وشرح البشمهندس جمال الكل بيشكر فيه، واللابات فعلًا مفيدة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-kareem-loulah.jpg'],
            ['name' => 'Mohammed A. Salam', 'meta' => 'تعليق على Facebook', 'text' => 'ما شاء الله، أخلاق وعلم وشرح فاخر من الآخر. أنا لولا الملامة كنت أخدت الكورس تاني من حلاوة الشرح.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mohammed-salam.jpg'],
            ['name' => 'Mohamed Desokey', 'meta' => 'تعليق على Facebook', 'text' => 'حرفيًا أحسن instructor هتشوفه. أنا باخد معاه DevOps حاليًا، والله ولا أروع، مش هتندم بجد.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mohamed-desokey.jpg'],
            ['name' => 'Mikhail Farag', 'meta' => 'جروب DevOps Egypt', 'text' => 'سينيور محترمين، وبشمهندس جمال محمد ممتاز جدًا، ربنا يبارك، وبيراعي ربنا جدًا في شغله.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mikhail-farag.jpg'],
            ['name' => 'OsAma Ammar', 'meta' => 'تعليق على Facebook', 'text' => 'ما شاء الله عليه ربنا يباركله، بيراعي ربنا في شغله ومنظم جدًا.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-osama-ammar.jpg'],
            ['name' => 'Ahmed Sayed Masry', 'meta' => 'تعليق على Facebook', 'text' => 'ممتاز جدًا عن تجربة. م. جمال محمد، تاخد معاه أي حاجة بيشرحها وانت مطمّن.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-ahmed-sayed.jpg'],
            ['name' => 'Alaa Eldin Aly', 'meta' => 'تعليق على Facebook', 'text' => 'سينيور ستيبس، المهندس جمال من الناس المحترمة اللي فاهمة المجال كويس جدًا وتقدر تعتمد عليه.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-alaa-eldin.jpg'],
            ['name' => 'Belal Othman', 'meta' => 'تعليق على Facebook', 'text' => 'مفيش أحسن منه بصراحة على حد علمي. مهندس جميل جدًا كشرح ومعلومات وتطبيق، اللهم بارك.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-belal-othman.jpg'],
            ['name' => 'Shady Shokr', 'meta' => 'تعليق على صفحة Senior Steps', 'text' => 'باشمهندس جمال من أحسن الـ instructors اللي تفهم منهم، وشخصية عسل بجد.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-shady-shokr.jpg'],
            ['name' => 'Mazen Mohamed', 'meta' => 'تعليق على Facebook', 'text' => 'كويسة جدًا، وبشمهندس جمال حاجة عظمة الصراحة. أنا مطلّع على عينه أسأله في كل سيشن.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mazen-mohamed.jpg'],
            ['name' => 'أحمد المصري', 'meta' => 'تعليق على Facebook', 'text' => 'م. جمال محمد أعتقد إنه أفضل واحد على الساحة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-ahmed-elmasry.jpg'],
            ['name' => 'Mohamed Nitros', 'meta' => 'تعليق على Facebook', 'text' => 'Senior Academy حلوة، والبشمهندس جمال شاطر ومنظم جدًا، عن تجربة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mohamed-nitros.jpg'],
            ['name' => 'Mostafa Elebzary', 'meta' => 'تعليق على Facebook', 'text' => 'أنا باخد الكورس ده في Senior Steps مع م. جمال، كويس جدًا بصراحة.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mostafa-elebzary.jpg'],
            ['name' => 'Ibrahim Salama', 'meta' => 'جروب DevOps Egypt', 'text' => 'مهندس جمال مفيش زيه بصراحة في سينيور ستيبس.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-ibrahim-salama.jpg'],
            ['name' => 'Abdelrahman Ahmed', 'meta' => 'تعليق على Facebook', 'text' => 'أفضل مكان Senior Steps IT، بشمهندس جمال كينج.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-abdelrahman-ahmed.jpg'],
            ['name' => 'Omar Mahgoub', 'meta' => 'تعليق على Facebook', 'text' => 'بشمهندس جمال، Senior Steps: 10/10.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-omar-mahgoub.jpg'],
        ], 'json', 'الآراء (proof = مسار الـ screenshot)'],
        ['polls_title', 'تصويتات علنية في جروب DevOps Egypt', 'text', 'التصويتات: العنوان'],
        ['polls_text', 'أعضاء في جروب DevOps Egypt (أكتر من 18 ألف عضو وقتها) سألوا: مين أحسن حد أذاكر معاه DevOps؟ وفين أحسن مكان؟ دي النتايج زي ما هي.', 'textarea', 'التصويتات: الوصف'],
        ['polls', [
            ['question' => 'مين كويس أو الأفضل أذاكر معاه الـ DevOps؟', 'label' => 'م. جمال محمد', 'value' => '78', 'votes' => '57', 'proof' => 'assets/proof/poll-gamal-78.jpg'],
            ['question' => 'مين كويس أو الأفضل أذاكر معاه الـ DevOps؟', 'label' => 'م. جمال محمد', 'value' => '76', 'votes' => '50', 'proof' => 'assets/proof/poll-gamal-76.jpg'],
            ['question' => 'أفضل مكان أخد فيه كورس DevOps؟ (6 اختيارات)', 'label' => 'Senior Steps', 'value' => '58', 'votes' => '24', 'proof' => 'assets/proof/poll-senior-58.jpg'],
        ], 'json', 'التصويتات'],
        ['how_title', 'وبنسأل عن العيوب كمان', 'text', 'طريقة جمع الفيدباك: العنوان'],
        ['how_text', 'بعد كل دبلومة بنسأل كل خريج نفس الأسئلة: شغال فين دلوقتي، إيه اللي عجبه، إيه اللي ماعجبهوش، واستفاد من الكورس بنسبة كام في المية. واللي بيكتبه، حلو أو وحش، بيوصل للمدرب.', 'textarea', 'طريقة جمع الفيدباك: النص'],
        ['certs_title', 'شهادات دولية خدها متدربينا', 'text', 'الشهادات: العنوان'],
        ['certs', [
            ['name' => 'Emhemed Ali E Ben Said', 'cert' => 'Red Hat Certified Architect (RHCA)', 'proof' => 'assets/proof/cert-emhemed-rhca.jpg'],
            ['name' => 'Emhemed Ali E Ben Said', 'cert' => 'EX380 · OpenShift Automation and Integration', 'proof' => 'assets/proof/cert-emhemed-ex380.jpg'],
            ['name' => 'Marwa Fouad Hamza', 'cert' => 'CKA · Certified Kubernetes Administrator', 'proof' => 'assets/proof/cert-marwa-cka.jpg'],
            ['name' => 'Marwa Fouad Hamza', 'cert' => 'Red Hat Certified OpenShift Administrator', 'proof' => 'assets/proof/cert-marwa-openshift.jpg'],
            ['name' => 'Omar Tamer', 'cert' => 'AWS Certified Solutions Architect – Associate', 'proof' => 'assets/proof/cert-omar-aws.jpg'],
        ], 'json', 'الشهادات'],
    ],

    // key => [[values it may still hold as seeded], new value]
    'replace' => [
        'alumni_companies' => [[$oldCompanies], [
            'Microsoft', 'IBM', 'Huawei', 'Egyptian Exchange (EGX)', 'Suez Canal Bank', 'VOIS',
            'Orange Business Services', 'Valeo', 'Systems Limited', 'SalamDev (Canada)', 'Tactful AI', 'Main Telecom',
            'Linux-Plus', 'Sakr Group', 'PC Link', 'Egyptian Banks Company',
        ]],
        'alumni_text' => [[$oldAlumniText], 'كل اسم هنا اشتغل فيه خريج من عندنا فعلًا، وعندنا الإثبات: بوست LinkedIn أو عرض شغل أو جدول التعيينات.'],
    ],

    // [image, caption]: photos added to the "about" gallery album.
    'gallery' => [
        ['assets/photos/about-efe-2026-class.jpg', 'دفعة DevOps مع EFE Egypt · 2026'],
        ['assets/photos/about-efe-honor-2026.jpg', 'تكريم Senior Academy في إفطار EFE Egypt · مارس 2026'],
        ['assets/photos/about-efe-graduation.jpg', 'تخرج برنامج DevOps مع EFE Egypt'],
        ['assets/photos/about-mock-interviews.jpg', 'Mock interviews قبل التخرج'],
        ['assets/photos/about-hti-2022.jpg', 'حفلة تخرج HTI · 2022'],
        ['assets/photos/about-shorouk-2025.jpg', 'Tech Talks أكاديمية الشروق · 2025'],
        ['assets/photos/about-ieee-2024.jpg', 'محاضرة مع IEEE Modern Academy · 2024'],
        ['assets/photos/about-football-2026.jpg', 'ماتش كورة مع المتدربين · 2026'],
    ],
];
