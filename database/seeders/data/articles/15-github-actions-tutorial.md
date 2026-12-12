---
slug: github-actions-tutorial
kind: lesson
tag: CI/CD
icon: pipeline
title: درس GitHub Actions بالعربي: أول workflow لبناء واختبار ونشر تطبيقك
seo_title: شرح GitHub Actions بالعربي بمثال عملي
excerpt: اكتب أول workflow في GitHub Actions: triggers و jobs و steps و secrets و cache، وابني Docker image وارفعها على GHCR بخطوات مشروحة.
published_at: 2026-12-13
---
لو الكود بتاعك على GitHub، عندك نظام CI/CD جاهز من غير ما تسطّب سيرفر. كل اللي محتاجه ملف YAML في فولدر `.github/workflows`.

## المصطلحات الخمسة

![هيكل GitHub Actions من الـ event إلى الـ workflow والـ jobs والـ steps](/assets/blog/diagrams/github-actions-tutorial.webp)

- **Event:** الحاجة اللي بتشغّل، زي push أو pull request.
- **Workflow:** ملف YAML كامل.
- **Job:** مجموعة خطوات على جهاز واحد. الـ jobs بتشتغل بالتوازي إلا لو ربطتهم.
- **Step:** أمر `run` أو action جاهزة بـ `uses`.
- **Runner:** الجهاز اللي بينفذ، وبيتمسح بعد الـ job.

## أول workflow: اختبار كل pull request

ملف `.github/workflows/ci.yml`:

```yaml
name: CI

on:
  pull_request:
  push:
    branches: [main]

permissions:
  contents: read

concurrency:
  group: ci-${{ github.ref }}
  cancel-in-progress: true

jobs:
  test:
    runs-on: ubuntu-latest
    timeout-minutes: 10
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-python@v5
        with:
          python-version: "3.13"
          cache: pip
      - run: pip install -r requirements.txt
      - run: pytest -q
```

ارفعه وافتح تاب **Actions**. من النهارده أي pull request هيظهر عليه علامة صح أو غلط.

- **`permissions`:** أقل صلاحية ممكنة للـ token.
- **`concurrency`:** لو رفعت تعديلين ورا بعض، القديم يتلغي وما يضيعش دقايق.
- **`cache: pip`:** المكتبات ما تنزلش من الأول كل مرة.

> الأرقام زي `@v4` بتتحدّث باستمرار، فشوف آخر نسخة في صفحة الـ action. وللأمان الأعلى، ثبّت الـ action بالـ commit SHA الكامل بدل الـ tag.

## ابني Docker image وارفعها

ضيف job تانية في نفس الملف تحت `jobs`، بتشتغل بعد نجاح الاختبارات وعلى `main` بس:

```yaml
  image:
    needs: test
    if: github.ref == 'refs/heads/main'
    runs-on: ubuntu-latest
    permissions:
      contents: read
      packages: write
    steps:
      - uses: actions/checkout@v4
      - uses: docker/setup-buildx-action@v3
      - uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}
      - uses: docker/build-push-action@v6
        with:
          push: true
          tags: ghcr.io/${{ github.repository }}:${{ github.sha }}
          cache-from: type=gha
          cache-to: type=gha,mode=max
```

الـ `GITHUB_TOKEN` بيتعمل أوتوماتيك لكل run وبينتهي بعده، فمش محتاج تخزن باسورد. ولاحظ إن اسم الـ image لازم حروفه small، فلو اسم الـ repo فيه حروف كبيرة اكتبه بإيدك.

## الـ secrets والـ environments

من **Settings ← Secrets and variables ← Actions** ضيف الـ secret، واستخدمه كده:

```yaml
      - run: ./deploy.sh
        env:
          API_TOKEN: ${{ secrets.API_TOKEN }}
```

عشان تحط موافقة قبل production، اعمل environment اسمه `production` وضيف required reviewers، وبعدين اكتب `environment: production` في الـ job. الميزة دي متاحة للـ public repos، وللـ private على حسب خطتك.

ولو هتنشر على AWS، ما تخزنش مفاتيح خالص. استخدم [OIDC](/blog/github-actions-oidc).

## شغّل الاختبار على أكتر من نسخة

```yaml
    strategy:
      matrix:
        python: ["3.12", "3.13"]
```

بعدها استخدم `${{ matrix.python }}` في خطوة الـ setup، وهيطلعلك job لكل نسخة.

## نقطة أمان لازم تعرفها

ما تحطش نص كتبه مستخدم جوه `run` على طول:

```yaml
      # wrong: a PR title can contain shell commands
      - run: echo "${{ github.event.pull_request.title }}"

      # right: pass it as an environment variable
      - run: echo "$TITLE"
        env:
          TITLE: ${{ github.event.pull_request.title }}
```

وابعد عن `pull_request_target` مع كود جاي من fork، إلا لو فاهم خطورته كويس.

## أشهر المشاكل

- **الـ workflow مش بيظهر:** الملف لازم يبقى في `.github/workflows` وآخره `.yml` أو `.yaml`.
- **Resource not accessible by integration:** ناقص سطر في `permissions`.
- **الـ secret فاضي في PR من fork:** ده مقصود للحماية.
- **YAML error:** المسافات. استخدم إضافة GitHub Actions في VS Code.

## أسئلة شائعة

### GitHub Actions مجاني؟

مجاني للـ public repos على الأجهزة العادية. والـ private ليها عدد دقايق مجانية كل شهر حسب الخطة. راجع [صفحة الأسعار](https://docs.github.com/en/billing/concepts/product-billing/github-actions) لأنها بتتغير.

### ينفع أشغّله على سيرفري؟

أيوه بـ self-hosted runner. بس ما تستخدمهوش مع public repo، لأن أي حد ممكن يبعت PR ينفّذ كود على سيرفرك.
