<?php

/*
 * Blog articles (SD.articles)
 * Generated from the static site in docs/. Edit content in the admin panel, not here.
 */

return [
    [
        'slug' => 'devops-roadmap-2027',
        'cover_image' => 'assets/blog/devops-roadmap-2027.webp',
        'tag' => 'Career',
        'icon' => 'map',
        'title' => 'Roadmap الـ DevOps في 2027: تبدأ بإيه وتسيب إيه',
        'excerpt' => 'مش محتاج تتعلم 40 أداة. ده الترتيب اللي بننصح بيه طلابنا، وليه.',
        'body' => [
            'أكبر غلطة بنشوفها إن الناس تبدأ بـ Kubernetes. Kubernetes بيقف على Linux والـ networking والـ containers، ولو الأساس ده مش ثابت كل حاجة فوقه هتبقى حفظ.',
            'الترتيب المقترح: Linux و Bash، بعدين Git، بعدين Docker، بعدين CI/CD بأداة واحدة، بعدين Cloud provider واحد كويس، بعدين Kubernetes و Terraform، وفي الآخر المراقبة والـ GitOps.',
            'خلي عندك مشروع واحد بيكبر معاك في كل مرحلة: تطبيق بسيط تعمله container، بعدين pipeline، بعدين تنشره على cloud، بعدين على cluster. ده اللي هيتكلم عنك في الإنترفيو.',
        ],
        'code_snippet' => null,
        'read_minutes' => 7,
        'published_at' => '2026-11-24',
    ],
    [
        'slug' => 'docker-image-size',
        'cover_image' => 'assets/blog/docker-image-size.webp',
        'tag' => 'Docker',
        'icon' => 'container',
        'title' => 'صغّر الـ Docker image بتاعك من 1.2GB لـ 60MB',
        'excerpt' => 'Multi-stage builds و base images صغيرة وترتيب الـ layers، بمثال عملي.',
        'body' => [
            'الـ image الكبيرة معناها pull أبطأ و scale أبطأ وثغرات أكتر. الحل الأول هو multi-stage build: بتبني في stage فيها كل أدوات الـ build، وبتنقل الناتج بس للـ stage الأخيرة.',
            'رتّب الـ layers من الأقل تغييرًا للأكتر: انسخ ملفات الـ dependencies الأول ونزّلها، وبعدين انسخ الكود. كده الـ cache يفضل شغال.',
            'وفي الآخر شغّل الـ container بـ user مش root، وافحص الـ image بـ Trivy في الـ pipeline.',
        ],
        'code_snippet' => 'FROM golang:1.23 AS build
WORKDIR /src
COPY go.* ./
RUN go mod download
COPY . .
RUN CGO_ENABLED=0 go build -o /app

FROM gcr.io/distroless/static
COPY --from=build /app /app
USER nonroot
ENTRYPOINT ["/app"]',
        'read_minutes' => 5,
        'published_at' => '2026-11-17',
    ],
    [
        'slug' => 'k8s-probes',
        'cover_image' => 'assets/blog/k8s-probes.webp',
        'tag' => 'Kubernetes',
        'icon' => 'wheel',
        'title' => 'Liveness ولا Readiness؟ الفرق اللي بيوقع production',
        'excerpt' => 'Probe غلط ممكن يعمل restart loop للتطبيق كله وقت الضغط.',
        'body' => [
            'الـ readiness probe بيقول للـ Service: ابعت traffic للـ pod ده ولا لأ. الـ liveness probe بيقول للـ kubelet: الـ container ده عايش ولا محتاج restart.',
            'لو خليت الـ liveness يعتمد على الداتابيز، أول ما الداتابيز تبطأ كل الـ pods هتعمل restart مع بعض، والمشكلة هتكبر بدل ما تصغر.',
            'القاعدة: liveness يفحص الـ process نفسه بس، و readiness يفحص إنه جاهز يخدم فعلًا. واستخدم startupProbe للتطبيقات البطيئة في البداية.',
        ],
        'code_snippet' => null,
        'read_minutes' => 6,
        'published_at' => '2026-11-09',
    ],
    [
        'slug' => 'terraform-state',
        'cover_image' => 'assets/blog/terraform-state.webp',
        'tag' => 'Terraform',
        'icon' => 'layers',
        'title' => 'Terraform state: ليه لازم يكون remote ومقفول',
        'excerpt' => 'ملف الـ state هو ذاكرة Terraform. لو ضاع أو اتعدل من اتنين في نفس الوقت، هتتعب.',
        'body' => [
            'الـ state على جهازك معناه إن محدش غيرك يقدر يشتغل، ولو الجهاز باظ البنية كلها بقت مجهولة لـ Terraform.',
            'حطه في S3 مع versioning، واستخدم locking عشان مفيش اتنين يعملوا apply في نفس اللحظة.',
            'وماتحطش secrets في الـ state لو تقدر، ولو اضطريت شفّر الـ bucket وحدد مين يقدر يقراه.',
        ],
        'code_snippet' => null,
        'read_minutes' => 4,
        'published_at' => '2026-10-28',
    ],
    [
        'slug' => 'sre-slo',
        'cover_image' => 'assets/blog/sre-slo.webp',
        'tag' => 'SRE',
        'icon' => 'chart',
        'title' => 'SLO بلغة بسيطة: إمتى نوقف الـ features ونصلّح',
        'excerpt' => 'Error budget بيحوّل النقاش من "مين غلطان" لـ "عندنا قد إيه رصيد".',
        'body' => [
            'الـ SLO هدف قابل للقياس، زي إن 99.9% من الطلبات ترجع في أقل من 300ms خلال 30 يوم.',
            'الـ 0.1% الباقية هي الـ error budget. لو الفريق صرفها بدري، الأولوية تروح للاستقرار قبل أي feature جديدة.',
            'ابدأ بـ SLO واحد لأهم رحلة للمستخدم، واعرضه على dashboard الكل شايفه.',
        ],
        'code_snippet' => null,
        'read_minutes' => 6,
        'published_at' => '2026-10-15',
    ],
    [
        'slug' => 'github-actions-oidc',
        'cover_image' => 'assets/blog/github-actions-oidc.webp',
        'tag' => 'CI/CD',
        'icon' => 'shield',
        'title' => 'وقّف تخزين AWS keys في GitHub: استخدم OIDC',
        'excerpt' => 'صلاحيات مؤقتة لكل run بدل مفاتيح دايمة ممكن تتسرب.',
        'body' => [
            'المفاتيح الدايمة في الـ secrets لو اتسربت بتفضل شغالة لحد ما حد يلاحظ.',
            'مع OIDC، الـ workflow بياخد token مؤقت من GitHub، و AWS بيبدله بـ role صلاحيته محددة وبتنتهي بعد دقايق.',
            'حدد الـ trust policy على الـ repo والـ branch بالظبط، عشان أي repo تاني مايقدرش ياخد نفس الـ role.',
        ],
        'code_snippet' => null,
        'read_minutes' => 5,
        'published_at' => '2026-10-02',
    ],
];
