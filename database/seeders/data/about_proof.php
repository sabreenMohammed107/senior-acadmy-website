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
        ['proof_text', 'كل رأي هنا اتكتب علني على LinkedIn أو في جروب DevOps Egypt على Facebook. دوس على "شوف الأصل" وهتلاقي الـ screenshot زي ما هو.', 'textarea', 'الآراء: الوصف'],
        ['quotes', [
            ['name' => 'Marc Anwer', 'meta' => 'Monitoring Administration Expert · Orange Business Services', 'text' => 'Honestly, you are truly the most wonderful instructor I\'ve ever had. I\'ve learned so much from you, and your way of teaching has made a real difference for me.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-marc-anwer.jpg'],
            ['name' => 'Mostafa Ashraf', 'meta' => 'IoT Engineer | DevOps Engineer', 'text' => 'الكورس كان مليء بالمعلومات القيمة، ونادرًا لما ألاقي حد يشرح المعلومة بطريقة بسيطة وكمان يقول أصل المعلومة دي إيه وإيه سبب وجودها… وبكده الواحد بيكون فاهم بجد، مش مجرد بينفّذ خطوات.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-mostafa-ashraf.jpg'],
            ['name' => 'Mohamed Hosny', 'meta' => 'System Administrator', 'text' => 'من أفضل المدربين في DevOps في العالم العربي.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-mohamed-hosny.jpg'],
            ['name' => 'Mostafa Gomaa', 'meta' => 'جروب DevOps Egypt', 'text' => 'شهادة لله، انت من أفضل الناس في Linux والـ DevOps في الوطن العربي.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-mostafa-gomaa.jpg'],
            ['name' => 'El.Rayes', 'meta' => 'رد على سؤال في جروب DevOps Egypt', 'text' => 'بشمهندس جمال محمد ممتاز الحقيقة، ربنا يباركله على علمه بجد.', 'source' => 'Facebook', 'proof' => 'assets/proof/fb-elrayes.jpg'],
            ['name' => 'Abdallah Assaker', 'meta' => 'ITIan · .NET Developer', 'text' => 'Thank you, Eng. Gamal. I truly appreciate your guidance and support throughout the journey.', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-abdallah-assaker.jpg'],
            ['name' => 'Sami Hajji', 'meta' => 'من فلسطين', 'text' => 'من أفضل الحسابات التي أتابعها وأنفعها!', 'source' => 'LinkedIn', 'proof' => 'assets/proof/li-sami-hajji.jpg'],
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
