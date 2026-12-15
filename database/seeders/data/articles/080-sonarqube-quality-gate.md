---
slug: sonarqube-quality-gate
kind: lesson
tag: CI/CD
icon: pipeline
title: شرح SonarQube و Quality Gate: امنع الكود الوحش قبل الدمج
seo_title: شرح SonarQube و Quality Gate بالعربي
excerpt: شغّله بـ Docker، واربطه بالـ pipeline، وافهم الأرقام، وليه تركز على الكود الجديد بس مش القديم كله.
published_at: 2026-09-10
---
المراجعة البشرية بتمسك التصميم الغلط، بس العين بتتعب وتعدّي null ممكن يوقّع التطبيق. SonarQube بيقرا الكود ويطلع الـ bugs والثغرات والتكرار أوتوماتيك.

## شغّله

```bash
docker run -d --name sonarqube -p 9000:9000 \
  -v sonar_data:/opt/sonarqube/data \
  sonarqube:community
```

افتح `http://localhost:9000`، وادخل بـ admin و admin، وغيّر الباسورد.

> لو الـ container قفل بسرعة، شوف اللوج. السبب المعتاد على Linux إن Elasticsearch محتاج `sudo sysctl -w vm.max_map_count=262144`.

الإعداد ده للتجربة. على production محتاج داتابيز PostgreSQL خارجية.

## افحص مشروع

اعمل token من الواجهة، وملف `sonar-project.properties`:

```properties
sonar.projectKey=api
sonar.sources=src
sonar.tests=tests
sonar.python.coverage.reportPaths=coverage.xml
```

```bash
docker run --rm -e SONAR_HOST_URL=http://host.docker.internal:9000 \
  -e SONAR_TOKEN="$SONAR_TOKEN" -v "$PWD:/usr/src" sonarsource/sonar-scanner-cli
```

SonarQube مش بيشغّل الـ tests. إنت بتشغلها وتديله ملف الـ coverage.

## في Jenkins

```groovy
stage('Sonar') {
  steps {
    withSonarQubeEnv('sonar') {
      sh 'sonar-scanner'
    }
  }
}
stage('Quality Gate') {
  steps {
    timeout(time: 5, unit: 'MINUTES') {
      waitForQualityGate abortPipeline: true
    }
  }
}
```

الخطوة التانية محتاجة webhook من SonarQube لـ Jenkins على `/sonarqube-webhook/`. من غيره هتفضل مستنية لحد الـ timeout، ودي أشهر مشكلة.

## الأرقام

| المقياس | يعني إيه |
|---|---|
| Bugs | كود غالبًا هيقع |
| Vulnerabilities | ثغرة أمنية |
| Code smells | شغال بس صعب الصيانة |
| Coverage | نسبة الكود اللي الـ tests بتعدّي عليه |
| Duplications | كود متكرر |

ممكن تلاقي الأسماء اختلفت شوية في الإصدارات الأحدث.

## ركز على الجديد بس

لو شغلته على مشروع عمره 5 سنين هتلاقي 4000 مشكلة، والفريق هيتجاهله من أول يوم. الـ Quality Gate الافتراضي ذكي: بيحاسب على **الكود الجديد** بس. القديم بيتحسن لوحده كل ما حد يعدّل فيه.

قيم بداية معقولة: مفيش bugs ولا ثغرات جديدة، و coverage على الجديد 80%.

## اللي مش بيعمله

- الـ coverage العالي مش معناه tests كويسة. ممكن test يعدّي على الكود من غير ما يتأكد من حاجة.
- مش بيفحص المكتبات والـ image كفاية. ضيف [Trivy](/blog/trivy-image-scanning).
- مش بديل لمراجعة إنسان للمنطق والتصميم.

ولو نبّهك على حاجة غلط، علّمها false positive ومعاها سبب. ما تقفلش القاعدة كلها.
