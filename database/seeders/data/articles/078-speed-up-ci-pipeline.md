---
slug: speed-up-ci-pipeline
kind: article
tag: CI/CD
icon: pipeline
title: الـ pipeline بطيء؟ 8 طرق تنزّله من نص ساعة لـ 5 دقايق
seo_title: تسريع CI/CD pipeline: 8 طرق عملية
excerpt: قيس الأول، وبعدين cache و parallel و path filters وترتيب ذكي، مع أمثلة GitHub Actions جاهزة.
published_at: 2026-04-10
---
لما الـ pipeline ياخد نص ساعة، الناس بتبطل تستناه: بيفتحوا شغل تاني، ويكبّروا الـ PR، ويدمجوا من غير ما يبصوا. السرعة هنا مش رفاهية.

## 1. قيس الأول

افتح آخر run وشوف وقت كل خطوة. غالبًا خطوتين بياخدوا 80% من الوقت. ابدأ بيهم ومتلمسش الباقي.

## 2. خزّن المكتبات

```yaml
- uses: actions/setup-node@v4
  with:
    node-version: 22
    cache: npm
- run: npm ci
```

## 3. اقسم الـ tests

```yaml
strategy:
  fail-fast: false
  matrix:
    shard: [1, 2, 3, 4]
steps:
  - run: npx jest --shard=${{ matrix.shard }}/4
```

أربع أجهزة بدل واحد. مع pytest استخدم `pytest -n auto` من مكتبة `pytest-xdist`.

## 4. شغّل اللي اتغير بس

```yaml
on:
  pull_request:
    paths:
      - "api/**"
      - ".github/workflows/api.yml"
```

تعديل في الـ README مش محتاج يبني Docker image.

> خد بالك: لو الـ check ده مطلوب للدمج واتعدّى، الـ PR هيفضل مستني. الحل job خفيفة بتنجح دايمًا ومعاها شرط جواها.

## 5. الرخيص الأول

الـ lint بيخلص في 20 ثانية. ما تستناش 10 دقايق tests عشان تعرف إن فيه قوس ناقص:

```yaml
jobs:
  lint: { ... }
  test:
    needs: lint
```

بس ما تربطش كل حاجة ببعض، وإلا هتضيّع التوازي.

## 6. الغي القديم

رفعت 3 commits ورا بعض؟ الأول والتاني مالهمش لازمة:

```yaml
concurrency:
  group: ${{ github.workflow }}-${{ github.ref }}
  cancel-in-progress: ${{ github.event_name == 'pull_request' }}
```

الشرط بيمنع إنه يلغي deploy شغال على `main`.

## 7. سرّع الـ Docker build

ترتيب سطور الـ Dockerfile وحفظ الـ cache لوحدهم ممكن ينزّلوا من 7 دقايق لدقيقة. التفاصيل في [Docker build cache](/blog/docker-build-cache).

ولو بتبني لـ arm64 على جهاز amd64 بالمحاكاة، ده بطيء جدًا. استخدم runner من نفس المعمارية.

## 8. ابني مرة واحدة

لو بتبني الـ image في staging وتبنيها تاني في production، إنت بتضيّع وقت، وكمان اللي اختبرته مش هو اللي نازل. ابنيها مرة، وانقل نفس الـ tag.

## الـ tests اللي بتفشل وتنجح لوحدها

الـ flaky tests أسوأ من البطيئة. كل واحد بيعمل re-run، والثقة بتضيع. سجّلها، واعزلها في job مش بتمنع الدمج، وصلّحها أو امسحها. ما تحطش retry وتنسى.

## الهدف

أقل من 10 دقايق من الـ push لحد النتيجة رقم كويس لمعظم الفرق. وخلي الاختبارات الطويلة، زي end-to-end الكاملة، تشتغل بعد الدمج أو كل ليلة.
