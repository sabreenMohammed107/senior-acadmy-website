---
slug: trivy-image-scanning
kind: lesson
tag: CI/CD
icon: pipeline
title: شرح Trivy: افحص Docker images والكود من الثغرات في الـ pipeline
seo_title: شرح Trivy لفحص ثغرات Docker images
excerpt: أوامر الفحص، وربطه بـ GitHub Actions، وإزاي تتعامل مع 200 ثغرة من غير ما توقّف الفريق.
published_at: 2026-08-07
---
تطبيقك فيه 50 سطر، والـ image بتاعته فيها مئات الباكدجات إنت ما كتبتهاش. أي واحدة فيهم ممكن تبقى باب مفتوح. Trivy بيقارنهم بقوايم الثغرات المعروفة في ثواني.

## جرّبه

```bash
docker run --rm -v /var/run/docker.sock:/var/run/docker.sock \
  aquasec/trivy image python:3.12
```

أو سطّبه، وبعدين:

```bash
trivy image my-api:1.4.0                 # image
trivy fs .                               # dependencies + secrets
trivy config ./terraform                 # misconfigurations
trivy k8s --report summary               # running cluster
```

## ركز على المهم

```bash
trivy image --severity HIGH,CRITICAL --ignore-unfixed my-api:1.4.0
```

`--ignore-unfixed` بتشيل الثغرات اللي لسه مالهاش إصلاح. مش هتقدر تعمل فيها حاجة دلوقتي غير إنك تغيّر الـ base image.

## في GitHub Actions

```yaml
- name: Scan
  uses: aquasecurity/trivy-action@<commit-sha>
  with:
    image-ref: ghcr.io/org/api:${{ github.sha }}
    severity: HIGH,CRITICAL
    ignore-unfixed: true
    exit-code: "1"
```

`exit-code: 1` هي اللي بتوقّف الـ pipeline. من غيرها هيطبع تقرير محدش هيقراه. وثبّت الـ action برقم commit راجعته بنفسك، لأن أي أداة بتدخل الـ pipeline بتشوف أسرارك.

حط الفحص **بعد** الـ build و **قبل** الـ push للـ registry.

## طلعلي 200 ثغرة!

ما تصلحهاش واحدة واحدة. بالترتيب:

1. **حدّث الـ base image:** `docker build --pull`. ده لوحده بيحل نسبة كبيرة.
2. **غيّرها لأصغر:** من `python:3.12` لـ `python:3.12-slim`. باكدجات أقل يعني ثغرات أقل.
3. **[Multi-stage](/blog/docker-image-size):** أدوات الـ build ما تدخلش الـ image النهائية.
4. **حدّث مكتبات التطبيق** اللي ليها إصلاح.

## استثناءات بشروط

ثغرة في جزء إنت مش بتستخدمه؟ سجّلها في `.trivyignore.yaml` بسبب وتاريخ انتهاء:

```yaml
vulnerabilities:
  - id: CVE-YYYY-NNNNN
    statement: "we do not parse XML"
    expired_at: 2027-03-01
```

```bash
trivy image --ignorefile .trivyignore.yaml my-api:1.4.0
```

بعد التاريخ هترجع تظهر، فحد يراجعها.

## ابدأ من غير ما توقف الفريق

- **أسبوع 1:** تقرير بس، من غير ما يوقّف.
- **أسبوع 2:** حدّثوا الـ base images.
- **أسبوع 3:** وقّف على CRITICAL اللي ليها إصلاح.
- **بعدها:** ضيف HIGH.

## النضيف النهارده مش نضيف بكرة

ثغرات جديدة بتتكشف كل يوم في images قديمة. شغّل فحص كل ليلة على اللي نازل production فعلًا، مش على الجديد بس. وكمّل باقي الخطوات في [تأمين Docker](/blog/docker-security).
