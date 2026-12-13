---
slug: jenkins-vs-github-actions
kind: article
tag: CI/CD
icon: pipeline
title: Jenkins ولا GitHub Actions؟ مقارنة صريحة من واقع الشغل
seo_title: مقارنة Jenkins و GitHub Actions
excerpt: التكلفة والصيانة والمرونة والأمان، ومين يناسب مين، وتتعلم أنهي الأول لو بتدوّر على شغل.
published_at: 2026-08-29
---
الاتنين بياخدوا الكود ويبنوه ويختبروه وينزّلوه. الفرق في مين بيدير السيرفر، وقد إيه تقدر تتحكم.

## المقارنة

| | Jenkins | GitHub Actions |
|---|---|---|
| السيرفر | عندك | عند GitHub، أو عندك |
| البداية | ساعات | دقايق |
| الملف | `Jenkinsfile` بـ Groovy | YAML |
| الإضافات | plugins كتير جدًا، بعضها مهجور | actions جاهزة |
| مكان الكود | أي Git | GitHub |
| الصيانة | تحديثات و plugins و backup | تقريبًا مفيش |
| التكلفة | سيرفر ووقت ناس | مجاني للـ public، وبالدقيقة للخاص |

## نفس الشغل بالاتنين

Jenkins:

```groovy
pipeline {
  agent { docker { image 'python:3.12-slim' } }
  stages {
    stage('Test') {
      steps {
        sh 'pip install -r requirements.txt'
        sh 'pytest'
      }
    }
  }
}
```

GitHub Actions:

```yaml
name: ci
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-python@v5
        with:
          python-version: "3.12"
          cache: pip
      - run: pip install -r requirements.txt
      - run: pytest
```

الفكرة واحدة: خطوات ورا بعض، كل واحدة ممكن توقّف اللي بعدها.

## Jenkins أحسن لما

- الكود والسيرفرات جوه شبكة مقفولة ومش مسموح يخرجوا.
- عندك أجهزة خاصة: موبايلات حقيقية أو معدات.
- عندك مئات الـ pipelines شغالة فعلًا عليه.

## GitHub Actions أحسن لما

- كودك على GitHub أصلًا.
- فريق صغير ومحدش فاضي يصون سيرفر.
- عايز تربط بـ AWS من غير مفاتيح عن طريق [OIDC](/blog/github-actions-oidc).

## الأمان

**Jenkins** سيرفر معاه مفاتيح كل حاجة، وثغراته وثغرات الـ plugins بتتستغل لو ما اتحدثش. ما تفتحوش للإنترنت مباشرة.

**GitHub Actions** خطره الأكبر الـ actions الخارجية. ثبّتها بالـ commit مش بالـ tag:

```yaml
- uses: some-org/some-action@<commit-sha>
```

وقلل صلاحيات الـ token: `permissions: contents: read`.

## أتعلم أنهي الأول؟

GitHub Actions، لأنك هتبدأ في دقايق ومن غير سيرفر، وهيبقى ظاهر في مشاريعك. وبعده Jenkins، لأنه لسه موجود في شركات كتير، خصوصًا الكبيرة والبنوك، وهتلاقيه مكتوب في إعلانات وظايف كتير.

اللي فاهم فكرة [CI/CD](/blog/ci-cd-explained) بينقل بينهم في أسبوع. دروس عملية: [Jenkins pipeline](/blog/jenkins-pipeline-tutorial) و [GitHub Actions](/blog/github-actions-tutorial).
