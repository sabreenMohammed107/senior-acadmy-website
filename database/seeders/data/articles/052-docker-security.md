---
slug: docker-security
kind: article
tag: Docker
icon: container
title: تأمين Docker: 9 خطوات عملية قبل ما تنزّل production
seo_title: تأمين Docker containers: 9 خطوات عملية
excerpt: user عادي بدل root، و image صغيرة، وفحص الثغرات، وصلاحيات أقل، وليه docker.sock أخطر ملف على السيرفر.
published_at: 2025-12-21
---
الـ container بيعزل، بس مش سور. الإعدادات الافتراضية معمولة عشان الأمور تشتغل بسهولة، مش عشان تبقى آمنة. دي تسع خطوات مرتبة من الأهم.

## 1. ما تشتغلش بـ root

```dockerfile
RUN useradd --system --uid 10001 app
USER 10001
```

اكتب الرقم مش الاسم، عشان Kubernetes يقدر يتأكد منه مع `runAsNonRoot`.

## 2. image صغيرة

كل أداة زيادة هي أداة في إيد اللي يخترقك. استخدم `slim` أو `distroless`، ومع [multi-stage build](/blog/docker-image-size) سيب أدوات الـ build بره.

## 3. ثبّت الإصدار

`FROM python:latest` النهارده غير بكرة. اكتب الإصدار، ولو عايز ضمان كامل اكتب الـ digest:

```dockerfile
FROM python:3.12-slim@sha256:...
```

## 4. افحص الثغرات

```bash
trivy image --severity HIGH,CRITICAL --exit-code 1 my-api:1.4.0
```

حطها في الـ pipeline. التفاصيل في [شرح Trivy](/blog/trivy-image-scanning).

## 5. مفيش أسرار جوه الـ image

`ENV PASSWORD=...` و `ARG` بيظهروا لأي حد معاه الـ image:

```bash
docker history --no-trunc my-api
```

لو محتاج سر وقت الـ build بس:

```dockerfile
RUN --mount=type=secret,id=npmrc,target=/root/.npmrc npm ci
```

## 6. قلل الصلاحيات

```bash
docker run -d \
  --read-only --tmpfs /tmp \
  --cap-drop ALL \
  --security-opt no-new-privileges \
  --memory 512m --cpus 1 --pids-limit 200 \
  my-api:1.4.0
```

- `--read-only`: اللي يدخل مش هيعرف يكتب ملفات.
- `--cap-drop ALL`: بيشيل صلاحيات الـ kernel. لو التطبيق احتاج واحدة، رجّعها لوحدها بـ `--cap-add`.
- الحدود بتمنع container واحد يوقّع السيرفر.

جرّبهم واحد واحد، لأن بعض التطبيقات محتاجة تكتب في فولدر معين.

## 7. إياك و docker.sock

```bash
-v /var/run/docker.sock:/var/run/docker.sock
```

السطر ده بيدي الـ container تحكم كامل في السيرفر، زي root بالظبط. لو أداة بتطلبه، اسأل هل فيه طريقة تانية. ونفس الكلام على `--privileged`. وأي user في جروب `docker` على السيرفر هو فعليًا root.

## 8. ما تفتحش بورتات زيادة

`-p 5432:5432` بيفتح الداتابيز للإنترنت وبيتخطى UFW. التفاصيل في [شرح UFW](/blog/ufw-firewall).

## 9. حدّث

الـ image اللي كانت نضيفة من 3 شهور فيها ثغرات معروفة دلوقتي. اعمل build كل أسبوع حتى لو الكود ما اتغيرش، وحدّث Docker نفسه على السيرفر.

## ابدأ منين؟

لو عندك وقت لحاجة واحدة النهارده، اعمل رقم 1 ورقم 7. دول أكبر فرق بأقل مجهود.
