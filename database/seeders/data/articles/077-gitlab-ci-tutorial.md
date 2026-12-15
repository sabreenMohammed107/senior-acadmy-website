---
slug: gitlab-ci-tutorial
kind: lesson
tag: CI/CD
icon: pipeline
title: درس GitLab CI: ملف gitlab-ci.yml كامل من الـ test للـ deploy
seo_title: شرح GitLab CI/CD بالعربي
excerpt: pipeline كامل ومشروح: stages و cache و artifacts و rules و environments، وبناء Docker image من غير أخطاء.
published_at: 2025-05-05
---
لو شركتك بتستخدم GitLab، فالـ CI/CD موجود جواه من غير تسطيب أي حاجة. كل اللي محتاجه ملف واحد اسمه `.gitlab-ci.yml` في أول المشروع.

## الملف كامل

```yaml
stages: [test, build, deploy]

variables:
  IMAGE: $CI_REGISTRY_IMAGE:$CI_COMMIT_SHORT_SHA

test:
  stage: test
  image: python:3.12-slim
  cache:
    key:
      files: [requirements.txt]
    paths: [.cache/pip]
  variables:
    PIP_CACHE_DIR: "$CI_PROJECT_DIR/.cache/pip"
  script:
    - pip install -r requirements.txt
    - pytest --junitxml=report.xml
  artifacts:
    when: always
    reports:
      junit: report.xml
  rules:
    - if: $CI_PIPELINE_SOURCE == "merge_request_event"
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH

build:
  stage: build
  image: docker:27
  services: [docker:27-dind]
  script:
    - echo "$CI_REGISTRY_PASSWORD" | docker login -u "$CI_REGISTRY_USER" --password-stdin "$CI_REGISTRY"
    - docker build -t "$IMAGE" .
    - docker push "$IMAGE"
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH

deploy:
  stage: deploy
  image: alpine/k8s:1.31.0
  script:
    - kubectl set image deploy/api api="$IMAGE"
    - kubectl rollout status deploy/api --timeout=5m
  environment:
    name: production
    url: https://api.example.com
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
      when: manual
```

## شرح الأجزاء

- **`stages`:** الـ jobs في نفس الـ stage بتشتغل مع بعض، ولو واحدة فشلت اللي بعدها ما يبدأش.
- **`rules`:** إمتى الـ job تشتغل. هنا الـ test على كل merge request، والباقي على الفرع الأساسي.
- **متغيرات `CI_...`:** GitLab بيجهزها لوحده، ومنها بيانات الدخول للـ registry بتاعه.
- **`when: manual`:** زرار لازم حد يدوسه قبل production.
- **`environment`:** بيخليك تشوف إيه اللي نازل فين، وترجع من الواجهة.

## cache ولا artifacts؟

| | cache | artifacts |
|---|---|---|
| لإيه | تسريع، زي المكتبات | نقل ناتج لـ job تانية |
| مضمون يبقى موجود | لأ | أيوه |
| بينزل من الواجهة | لأ | أيوه |

لو الـ pipeline بيقع لما الـ cache يبقى فاضي، يبقى إنت بتستخدمه مكان الـ artifacts.

## الأسرار

من Settings ثم CI/CD ثم Variables. فعّل:

- **Masked:** ما يظهرش في اللوج.
- **Protected:** متاح للفروع المحمية بس، فمحدش يقدر يسحبه بـ branch جديد.

## الـ Runner

على gitlab.com فيه runners جاهزة. على نسخة عندك لازم تسجل واحد:

```bash
gitlab-runner register
```

## مشاكل شائعة

- **This job is stuck:** مفيش runner بنفس الـ tags.
- **Cannot connect to the Docker daemon:** الـ runner محتاج `privileged = true` عشان dind، أو استخدم أداة بناء من غير daemon زي Buildah.
- **الـ pipeline بيشتغل مرتين:** مرة للـ branch ومرة للـ merge request. الـ `rules` اللي فوق بتمنع ده.
- **YAML غلط:** افتح Pipeline editor وجرّب Validate قبل ما ترفع.

المتغيرات مختلفة بس الفكرة نفسها زي [GitHub Actions](/blog/github-actions-tutorial).
